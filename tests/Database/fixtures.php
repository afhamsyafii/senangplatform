<?php

// Synthetic records only. Shared by the disposable database and browser checks.
return [
    'users' => [['email_key' => hash('sha256', 'member@example.test'), 'name' => 'Test Member', 'email' => 'member@example.test', 'password' => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT)]],
    'solutions' => [['name' => 'Demo Suite', 'slug' => 'demo', 'category' => 'Education', 'overview' => 'Sample overview', 'solution_content' => '<p><strong>Demo description</strong></p>', 'theme_color' => '#163fcc', 'solution_url' => 'https://unapproved.invalid/']],
    'solution_features' => [['solution_id' => 1, 'feature_name' => 'Reporting']],
    'pricing_plans' => [['solution_id' => 1, 'plan_name' => 'Standard', 'monthly_price' => 15, 'yearly_price' => 150, 'cta_url' => '/contact-us']],
    'pages' => [['page_name' => 'About', 'slug' => 'about', 'page_content' => '<p>About our demo</p>']],
    'menus' => [['menu_name' => 'Main', 'location_name' => 'footer']],
    'menu_items' => [['menu_id' => 1, 'item_name' => 'Company'], ['menu_id' => 1, 'parent_id' => 1, 'page_id' => 1, 'item_name' => 'About', 'url' => '/page/about']],
    'video_categories' => [['name' => 'Lessons', 'slug' => 'lessons']],
    'solution_videos' => [['solution_id' => 1, 'category_id' => 1, 'title' => 'Lesson one', 'video_type' => 'youtube', 'video_url' => 'https://www.youtube.com/watch?v=abcdefghijk']],
    'contacts' => [['full_name' => 'Sample', 'email' => 'sample@example.test', 'subject' => 'Demo', 'message' => 'Hello', 'phone' => '0123456789']],
    'company_details' => [['company_name' => 'Demo Company', 'brand_name' => 'Demo Company']],
    'visits' => [['visit_date' => '2026-01-01']],
];
