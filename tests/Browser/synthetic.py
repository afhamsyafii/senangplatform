"""Loopback-only TLS fixture for browser 303 navigation. Never forwards traffic."""
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
import ssl
import subprocess
import threading


def synthetic_destination(directory):
    cert, key = directory / 'test.pem', directory / 'test.key'
    subprocess.run(['openssl', 'req', '-x509', '-newkey', 'rsa:2048', '-nodes',
                    '-subj', '/CN=launch.example.test', '-days', '1',
                    '-keyout', key, '-out', cert], check=True, stderr=subprocess.DEVNULL)
    tls = ssl.SSLContext(ssl.PROTOCOL_TLS_SERVER)
    tls.load_cert_chain(cert, key)

    class Fixture(BaseHTTPRequestHandler):
        def log_message(self, *args):
            pass

        def do_CONNECT(self):
            if self.path != 'launch.example.test:443':
                self.send_error(403)
                return
            self.send_response_only(200, 'Connection Established')
            self.end_headers()
            try:
                wrapped = tls.wrap_socket(self.connection, server_side=True)
            except ssl.SSLError as error:
                # Chromium probes the disposable self-signed certificate before retrying.
                if error.reason != 'SSLV3_ALERT_CERTIFICATE_UNKNOWN':
                    raise
                return
            with wrapped as stream:
                self.connection = self.request = stream
                self.setup()
                self.handle_one_request()
                self.close_connection = True

        def do_GET(self):
            if self.path != '/open' or any(h in self.headers for h in ('Referer','Cookie','Authorization')):
                self.send_error(403)
                return
            self.send_response(200)
            self.send_header('Content-Type','text/html')
            self.end_headers()
            self.wfile.write(b'<html lang="en"><title>Test destination</title><main><h1>Synthetic redirect received</h1></main></html>')

    server = ThreadingHTTPServer(('127.0.0.1', 0), Fixture)
    threading.Thread(target=server.serve_forever, daemon=True).start()
    return server
