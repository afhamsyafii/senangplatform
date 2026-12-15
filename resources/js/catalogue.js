document.addEventListener("DOMContentLoaded", function () {

    const track = document.getElementById("carouselTrack");
    if (!track) return;
    const items = Array.from(track.children);
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    let currentIndex = 0;
    let autoScroll = true;
    let autoScrollTimer;

    // 🔁 CREATE LOOP (CLONE ITEMS 3X)
    const cloneItems = () => {
        const cloneBefore = items.map(el => el.cloneNode(true));
        const cloneAfter = items.map(el => el.cloneNode(true));

        cloneBefore.forEach(el => track.append(el));
        cloneAfter.forEach(el => track.append(el));
    };

    cloneItems();

    const allItems = Array.from(track.children);
    const originalLength = items.length;
    const startIndex = originalLength; // middle set

    currentIndex = startIndex;

    // 🎯 CENTER ITEM
    function centerItem(index) {
        const item = allItems[index];
        const containerWidth = track.offsetWidth;
        const itemLeft = item.offsetLeft;
        const itemWidth = item.offsetWidth;

        const scrollLeft = itemLeft - (containerWidth / 2) + (itemWidth / 2);

        track.scrollTo({
            left: scrollLeft,
            behavior: "smooth"
        });

        // ACTIVE STATE
        document.querySelectorAll(".carousel-item").forEach(el => el.classList.remove("active"));
        item.classList.add("active");

        syncTabs(item.dataset.id);
    }

    // 🔄 SYNC WITH YOUR EXISTING TAB SYSTEM
    function syncTabs(slug) {
        document.querySelectorAll(".tab-card").forEach(c => c.classList.remove("active"));
        document.querySelectorAll(".info-bar").forEach(i => i.classList.remove("active"));
        document.querySelectorAll(".tab-dynamic").forEach(d => d.classList.remove("active"));
        document.querySelectorAll(".tab-video").forEach(v => v.classList.remove("active"));
        document.querySelectorAll(".pricing-section").forEach(p => p.classList.remove("active"));


        document.getElementById("info-" + slug)?.classList.add("active");
        document.getElementById("dynamic-" + slug)?.classList.add("active");
        document.getElementById("video-" + slug)?.classList.add("active");
        document.getElementById("pricing2-" + slug)?.classList.add("active");
    }

    // ▶ NEXT / PREV
    function goNext() {
        currentIndex = (currentIndex + 1) % allItems.length;
        centerItem(currentIndex);
    }

    function goPrev() {
        currentIndex = (currentIndex + allItems.length - 1) % allItems.length;
        centerItem(currentIndex);
    }

    nextBtn.addEventListener("click", goNext);
    prevBtn.addEventListener("click", goPrev);

    track.addEventListener('keydown', event => {
        if (['Enter', ' '].includes(event.key)) {
            event.preventDefault();
            event.target.click();
        }
    });
    // 🖱 CLICK ITEM
    track.addEventListener("click", function (e) {
        const item = e.target.closest(".carousel-item");
        if (!item) return;

        currentIndex = allItems.indexOf(item);
        centerItem(currentIndex);
    });



    // 🚀 INIT
    setTimeout(() => {
        centerItem(currentIndex);
    }, 200);

});

// PRICING TOGGLE
    document.querySelectorAll(".tab-pricing").forEach(section => {

        const monthlyBtn = section.querySelector(".monthlyBtn");
        const yearlyBtn = section.querySelector(".yearlyBtn");
        const prices = section.querySelectorAll(".price-value");
        const labels = section.querySelectorAll(".price-label");

        if (!monthlyBtn || !yearlyBtn) return;

        // Formatter for MYR
        const formatCurrency = (value) => {
            return new Intl.NumberFormat('en-MY', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(value);
        };

        monthlyBtn.onclick = () => {
            monthlyBtn.classList.add("active");
            yearlyBtn.classList.remove("active");

            prices.forEach(price => {
                let val = parseFloat(price.dataset.monthly || 0);
                price.innerText = "RM " + formatCurrency(val);
            });

            labels.forEach(label => label.innerText = "/mo");
        };

        yearlyBtn.onclick = () => {
            yearlyBtn.classList.add("active");
            monthlyBtn.classList.remove("active");

            prices.forEach(price => {
                let val = parseFloat(price.dataset.yearly || 0);
                price.innerText = "RM " + formatCurrency(val);
            });

            labels.forEach(label => label.innerText = "/yr");
        };

    });
