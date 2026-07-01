<?php

namespace App\Helpers;

class ShortcodeHelper
{
    public static function parse($content)
    {
        if (empty($content)) {
            return '';
        }

        // Parse [spoiler title="..."] ... [/spoiler]
        $content = preg_replace_callback(
            '/(?:<p>(?:&nbsp;|\s|<br>)*)?\[spoiler\s+title=&quot;([^&]+)&quot;\](?:(?:&nbsp;|\s|<br>)*<\/p>)?(.*?)(?:<p>(?:&nbsp;|\s|<br>)*)?\[\/spoiler\](?:(?:&nbsp;|\s|<br>)*<\/p>)?/isu',
            function ($matches) {
                $title = $matches[1];
                $body = trim($matches[2]);
                return '<details class="txec-spoiler"><summary><span>' . $title . '</span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></summary><div class="spoiler-content">' . $body . '</div></details>';
            },
            $content
        );

        // Also support non-escaped quotes just in case
        $content = preg_replace_callback(
            '/(?:<p>(?:&nbsp;|\s|<br>)*)?\[spoiler\s+title="([^"]+)"\](?:(?:&nbsp;|\s|<br>)*<\/p>)?(.*?)(?:<p>(?:&nbsp;|\s|<br>)*)?\[\/spoiler\](?:(?:&nbsp;|\s|<br>)*<\/p>)?/isu',
            function ($matches) {
                $title = htmlspecialchars($matches[1], ENT_QUOTES, 'UTF-8');
                $body = trim($matches[2]);
                return '<details class="txec-spoiler"><summary><span>' . $title . '</span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></summary><div class="spoiler-content">' . $body . '</div></details>';
            },
            $content
        );

        return $content;
    }
}
