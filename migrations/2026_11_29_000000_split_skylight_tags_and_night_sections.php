<?php

/*
 * This file is part of ernestdefoe/skylight.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Illuminate\Database\Schema\Builder;

/*
 * 1.2 gives Tags and Night their own switches under Member personalization;
 * before, they came with the Discussion list and Background sections. A forum
 * that chose its sections keeps what members could change: Tags stays open
 * where the list view was, Night where the background was. ('' = every
 * section, nothing to do.)
 */
return [
    'up' => function (Builder $schema) {
        $settings = $schema->getConnection()->table('settings');
        $key = 'ernestdefoe-skylight.sections';
        $sections = json_decode((string) $settings->where('key', $key)->value('value'), true);

        if (! is_array($sections)) {
            return;
        }

        foreach (['view' => 'tags', 'background' => 'night'] as $from => $to) {
            if (in_array($from, $sections, true) && ! in_array($to, $sections, true)) {
                $sections[] = $to;
            }
        }

        $settings->where('key', $key)->update(['value' => json_encode(array_values($sections))]);
    },
    'down' => function (Builder $schema) {
        // Back to one section each: drop the two keys from a chosen list.
        $settings = $schema->getConnection()->table('settings');
        $key = 'ernestdefoe-skylight.sections';
        $sections = json_decode((string) $settings->where('key', $key)->value('value'), true);

        if (is_array($sections)) {
            $settings->where('key', $key)->update(['value' => json_encode(array_values(array_diff($sections, ['tags', 'night'])))]);
        }
    },
];
