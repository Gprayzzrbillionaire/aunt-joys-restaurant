<?php
function getContent($section, $key, $default = '') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT content_value FROM site_content WHERE section = ? AND content_key = ?");
        $stmt->execute([$section, $key]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? $result['content_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function getAllContent($section = null) {
    global $pdo;
    
    try {
        if ($section) {
            $stmt = $pdo->prepare("SELECT * FROM site_content WHERE section = ? ORDER BY content_key");
            $stmt->execute([$section]);
        } else {
            $stmt = $pdo->query("SELECT * FROM site_content ORDER BY section, content_key");
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

function isFeatureEnabled($feature_name) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT content_value FROM site_content WHERE section = 'features' AND content_key = ?");
        $stmt->execute([$feature_name]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? ($result['content_value'] == '1') : true; // Default to enabled
    } catch (Exception $e) {
        return true;
    }
}

function getSiteSetting($key, $default = '') {
    return getContent('settings', $key, $default);
}

function getHomepageSetting($key, $default = '') {
    return getContent('homepage', $key, $default);
}

function getSocialLink($platform) {
    return getContent('social', $platform, '');
}

function getFeatureDescription($feature, $default = '') {
    return getContent('features', $feature, $default);
}

// Helper function to safely output content with HTML encoding
function safeContent($section, $key, $default = '') {
    return htmlspecialchars(getContent($section, $key, $default));
}

// Helper function for conditional content display
function showContentIf($condition, $section, $key, $default = '') {
    return $condition ? getContent($section, $key, $default) : '';
}

// Get style/color settings
function getStyleSetting($key, $default = '') {
    return getContent('styles', $key, $default);
}

// Check if section should be displayed
function shouldShowSection($section_name) {
    return isFeatureEnabled($section_name);
}

// Get menu page content
function getMenuPageContent($key, $default = '') {
    return getContent('menu_page', $key, $default);
}

// Get footer content
function getFooterContent($key, $default = '') {
    return getContent('footer', $key, $default);
}

// Generate dynamic CSS from style settings
function generateDynamicCSS() {
    $primary = getStyleSetting('primary_color', '#e63946');
    $secondary = getStyleSetting('secondary_color', '#d4af37');
    $text = getStyleSetting('text_color', '#333333');
    $background = getStyleSetting('background_color', '#ffffff');
    $font = getStyleSetting('font_family', 'Poppins, sans-serif');
    
    return "
    <style>
        :root {
            --primary: {$primary};
            --secondary: {$secondary};
            --text: {$text};
            --background: {$background};
            --font-family: {$font};
        }
        body { 
            font-family: var(--font-family); 
            color: var(--text); 
            background-color: var(--background);
        }
        .btn { background-color: var(--primary); }
        .btn-secondary { background-color: var(--secondary); }
    </style>
    ";
}

// Render section conditionally
function renderSection($section_name, $content_callback) {
    if (shouldShowSection($section_name)) {
        return $content_callback();
    }
    return '';
}

// Get all content for a specific page
function getPageContent($page_name) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT content_key, content_value FROM site_content WHERE section = ?");
        $stmt->execute([$page_name]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $content = [];
        foreach ($results as $row) {
            $content[$row['content_key']] = $row['content_value'];
        }
        
        return $content;
    } catch (Exception $e) {
        return [];
    }
}
?>