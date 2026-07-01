<?php

// Simulate what happens when user submits the form with a Thai slug
// This mimics the full validation + save flow

// Simulate validated data (what Laravel's validate() would return)
function simulateUpdate($requestSlug, $requestTitle, $existingSlug, $articleId = 5) {
    $validated = [
        'slug' => $requestSlug,      // Could be empty string '' or null
        'title' => $requestTitle,
        'title_en' => null,
        'slug_en' => null,
    ];
    
    // This is exactly the controller code
    $titleSlug = trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $requestTitle), '-');
    $slug = $validated['slug'] ?: ($titleSlug ?: ($existingSlug ?: 'random'));
    $titleEnSlug = !empty($validated['title_en']) ? trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $validated['title_en']), '-') : null;
    $slug_en = $validated['slug_en'] ?? $titleEnSlug;
    
    return compact('slug', 'slug_en', 'titleSlug');
}

echo "=== Case 1: User types new Thai slug ===" . PHP_EOL;
$r = simulateUpdate('กิจกรรม-ทดสอบ-ใหม่', 'กิจกรรมทดสอบภาษาไทย', 'old-slug');
echo "Submitted slug : 'กิจกรรม-ทดสอบ-ใหม่'" . PHP_EOL;
echo "Result slug    : " . $r['slug'] . PHP_EOL;
echo "Correct?       : " . ($r['slug'] === 'กิจกรรม-ทดสอบ-ใหม่' ? 'YES ✓' : 'NO ✗ (used: ' . $r['slug'] . ')') . PHP_EOL;
echo PHP_EOL;

echo "=== Case 2: User clears slug (empty string) - should auto-gen from title ===" . PHP_EOL;
$r2 = simulateUpdate('', 'กิจกรรมทดสอบภาษาไทย', 'old-slug');
echo "Submitted slug : '' (empty)" . PHP_EOL;
echo "Result slug    : " . $r2['slug'] . PHP_EOL;
echo "titleSlug      : " . $r2['titleSlug'] . PHP_EOL;
echo PHP_EOL;

echo "=== Case 3: User submits original slug unchanged (same as existing) ===" . PHP_EOL;
$r3 = simulateUpdate('existing-thai-slug', 'กิจกรรมทดสอบ', 'existing-thai-slug');
echo "Submitted slug : 'existing-thai-slug'" . PHP_EOL;
echo "Result slug    : " . $r3['slug'] . PHP_EOL;
echo PHP_EOL;

// Key issue check: Does '' (empty string) evaluate as falsy in PHP?
echo "=== CRITICAL: PHP falsy check ===" . PHP_EOL;
$emptyStr = '';
echo "Empty string '' is falsy: " . (empty($emptyStr) ? 'YES (treated as empty, will auto-gen)' : 'NO') . PHP_EOL;
$nullVal = null;
echo "Null is falsy: " . (empty($nullVal) ? 'YES (treated as empty, will auto-gen)' : 'NO') . PHP_EOL;
$thaiSlug = 'กิจกรรม-ทดสอบ';
echo "Thai slug '$thaiSlug' is falsy: " . (empty($thaiSlug) ? 'YES' : 'NO - will be used as-is ✓') . PHP_EOL;
echo PHP_EOL;

// Check: What does validate() return for nullable field with empty value?
echo "=== Simulation: validate() with nullable slug ===" . PHP_EOL;
// In Laravel: nullable means if value is '' or null, it becomes null in validated
// So $validated['slug'] would be NULL when user submits empty string
$validated_slug_when_empty = null; // This is what Laravel returns for nullable empty
echo "nullable slug from empty input = " . var_export($validated_slug_when_empty, true) . PHP_EOL;
echo "null ?: 'fallback' = " . ($validated_slug_when_empty ?: 'fallback') . " (uses fallback ✓)" . PHP_EOL;
