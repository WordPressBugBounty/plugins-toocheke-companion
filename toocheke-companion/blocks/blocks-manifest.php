<?php
// This file is generated from the block.json files. Do not edit it by hand.
return array (
  'all-series-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/all-series-block',
    'title' => 'Toocheke All Series',
    'category' => 'toocheke-companion',
    'icon' => 'list-view',
    'description' => 'Displays all comic series on your website.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'comicsOrder' => 
      array (
        'type' => 'string',
        'enum' => 
        array (
          0 => '',
          1 => 'ASC',
          2 => 'DESC',
        ),
      ),
      'linkTo' => 
      array (
        'type' => 'string',
        'default' => 'comic',
        'enum' => 
        array (
          0 => 'comic',
          1 => 'series',
        ),
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'all-chapters-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/all-chapters-block',
    'title' => 'Toocheke All Chapters',
    'category' => 'toocheke-companion',
    'icon' => 'text-page',
    'description' => 'Displays all chapters, optionally from one series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'latest-chapters-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/latest-chapters-block',
    'title' => 'Toocheke Latest Chapters',
    'category' => 'toocheke-companion',
    'icon' => 'format-aside',
    'description' => 'Displays the latest chapters, optionally from one series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'first-comic-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/first-comic-block',
    'title' => 'Toocheke First Comic',
    'category' => 'toocheke-companion',
    'icon' => 'arrow-left-alt2',
    'description' => 'Displays the very first comic.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'latest-comic-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/latest-comic-block',
    'title' => 'Toocheke Latest Comic',
    'category' => 'toocheke-companion',
    'icon' => 'arrow-right-alt2',
    'description' => 'Displays the very latest comic.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'latest-comics-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/latest-comics-block',
    'title' => 'Toocheke Latest Comics',
    'category' => 'toocheke-companion',
    'icon' => 'images-alt2',
    'description' => 'Displays the latest comics, optionally from one series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
      'limit' => 
      array (
        'type' => 'number',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'top-ten-comics-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/top-ten-comics-block',
    'title' => 'Toocheke Top Ten Comics',
    'category' => 'toocheke-companion',
    'icon' => 'star-filled',
    'description' => 'Displays the top ten most liked comics.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'scheduled-comics-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/scheduled-comics-block',
    'title' => 'Toocheke Scheduled Comics',
    'category' => 'toocheke-companion',
    'icon' => 'calendar',
    'description' => 'Displays comics scheduled for future release.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'comic-archive-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/comic-archive-block',
    'title' => 'Toocheke Comic Archive',
    'category' => 'toocheke-companion',
    'icon' => 'archive',
    'description' => 'Displays the comic archive, optionally for one series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'collection-archive-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/collection-archive-block',
    'title' => 'Toocheke Collection Archive',
    'category' => 'toocheke-companion',
    'icon' => 'portfolio',
    'description' => 'Displays comics from a collection.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'term' => 
      array (
        'type' => 'string',
        'control' => 'term:collections',
        'toochekeRequired' => true,
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'chapter-archive-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/chapter-archive-block',
    'title' => 'Toocheke Chapter Archive',
    'category' => 'toocheke-companion',
    'icon' => 'admin-page',
    'description' => 'Displays comics from a chapter.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'term' => 
      array (
        'type' => 'string',
        'control' => 'term:chapters',
        'toochekeRequired' => true,
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'tag-archive-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/tag-archive-block',
    'title' => 'Toocheke Tag Archive',
    'category' => 'toocheke-companion',
    'icon' => 'tag',
    'description' => 'Displays comics with a tag.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'term' => 
      array (
        'type' => 'string',
        'control' => 'term:comic_tags',
        'toochekeRequired' => true,
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'location-archive-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/location-archive-block',
    'title' => 'Toocheke Location Archive',
    'category' => 'toocheke-companion',
    'icon' => 'location',
    'description' => 'Displays comics set in a location.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'term' => 
      array (
        'type' => 'string',
        'control' => 'term:comic_locations',
        'toochekeRequired' => true,
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'character-archive-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/character-archive-block',
    'title' => 'Toocheke Character Archive',
    'category' => 'toocheke-companion',
    'icon' => 'groups',
    'description' => 'Displays comics featuring a character.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'term' => 
      array (
        'type' => 'string',
        'control' => 'term:comic_characters',
        'toochekeRequired' => true,
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'characters-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/characters-block',
    'title' => 'Toocheke Characters',
    'category' => 'toocheke-companion',
    'icon' => 'universal-access-alt',
    'description' => 'Displays all comic characters.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'current-year-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/current-year-block',
    'title' => 'Toocheke Current Year',
    'category' => 'toocheke-companion',
    'icon' => 'clock',
    'description' => 'Outputs the current year, handy for copyright lines.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'like-button-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/like-button-block',
    'title' => 'Toocheke Like Button',
    'category' => 'toocheke-companion',
    'icon' => 'heart',
    'description' => 'Displays a like button for the current post.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'continue-reading-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/continue-reading-block',
    'title' => 'Toocheke Continue Reading',
    'category' => 'toocheke-companion',
    'icon' => 'controls-play',
    'description' => 'A button that resumes where the visitor stopped reading. Needs reading-position tracking enabled in the options.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
      'buttonClass' => 
      array (
        'type' => 'string',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'all-manga-series-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/all-manga-series-block',
    'title' => 'Toocheke All Manga Series',
    'category' => 'toocheke-companion',
    'icon' => 'book-alt',
    'description' => 'Displays all manga series with publisher and genre filters.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'title' => 
      array (
        'type' => 'string',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'popular-manga-series-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/popular-manga-series-block',
    'title' => 'Toocheke Popular Manga Series',
    'category' => 'toocheke-companion',
    'icon' => 'star-filled',
    'description' => 'Displays the most liked manga series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'title' => 
      array (
        'type' => 'string',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'popular-manga-volumes-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/popular-manga-volumes-block',
    'title' => 'Toocheke Popular Manga Volumes',
    'category' => 'toocheke-companion',
    'icon' => 'star-filled',
    'description' => 'Displays the most liked manga volumes.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'title' => 
      array (
        'type' => 'string',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'popular-manga-chapters-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/popular-manga-chapters-block',
    'title' => 'Toocheke Popular Manga Chapters',
    'category' => 'toocheke-companion',
    'icon' => 'star-filled',
    'description' => 'Displays the most liked manga chapters.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'title' => 
      array (
        'type' => 'string',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'first-manga-series-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/first-manga-series-block',
    'title' => 'Toocheke First Manga Series',
    'category' => 'toocheke-companion',
    'icon' => 'arrow-left-alt2',
    'description' => 'Displays the first manga series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'latest-manga-series-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/latest-manga-series-block',
    'title' => 'Toocheke Latest Manga Series',
    'category' => 'toocheke-companion',
    'icon' => 'arrow-right-alt2',
    'description' => 'Displays the latest manga series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'first-manga-volume-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/first-manga-volume-block',
    'title' => 'Toocheke First Manga Volume',
    'category' => 'toocheke-companion',
    'icon' => 'arrow-left-alt2',
    'description' => 'Displays the first manga volume.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:manga_series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'latest-manga-volume-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/latest-manga-volume-block',
    'title' => 'Toocheke Latest Manga Volume',
    'category' => 'toocheke-companion',
    'icon' => 'arrow-right-alt2',
    'description' => 'Displays the latest manga volume.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:manga_series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'all-manga-volumes-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/all-manga-volumes-block',
    'title' => 'Toocheke All Manga Volumes',
    'category' => 'toocheke-companion',
    'icon' => 'books',
    'description' => 'Displays all manga volumes, optionally from one manga series.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'title' => 
      array (
        'type' => 'string',
      ),
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:manga_series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'all-manga-chapters-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/all-manga-chapters-block',
    'title' => 'Toocheke All Manga Chapters',
    'category' => 'toocheke-companion',
    'icon' => 'media-text',
    'description' => 'Displays all manga chapters, optionally from one series or volume.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'title' => 
      array (
        'type' => 'string',
      ),
      'sid' => 
      array (
        'type' => 'number',
        'control' => 'post:manga_series',
      ),
      'vid' => 
      array (
        'type' => 'number',
        'control' => 'post:manga_volume',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'notify-signup-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/notify-signup-block',
    'title' => 'Toocheke Notify Signup',
    'category' => 'toocheke-companion',
    'icon' => 'email-alt',
    'description' => 'Email notification signup form.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'attributes' => 
    array (
      'series' => 
      array (
        'type' => 'number',
        'control' => 'post:series',
      ),
      'mangaSeries' => 
      array (
        'type' => 'number',
        'control' => 'post:manga_series',
      ),
    ),
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'notify-confirmed-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/notify-confirmed-block',
    'title' => 'Toocheke Notify Confirmed',
    'category' => 'toocheke-companion',
    'icon' => 'yes-alt',
    'description' => 'Page shown after a subscriber confirms their email.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'notify-unsubscribed-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/notify-unsubscribed-block',
    'title' => 'Toocheke Notify Unsubscribed',
    'category' => 'toocheke-companion',
    'icon' => 'dismiss',
    'description' => 'Page shown after a subscriber unsubscribes.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
  'notify-manage-block' => 
  array (
    'apiVersion' => 3,
    'name' => 'toocheke-companion/notify-manage-block',
    'title' => 'Toocheke Notify Manage',
    'category' => 'toocheke-companion',
    'icon' => 'admin-settings',
    'description' => 'Page where subscribers manage their preferences.',
    'keywords' => 
    array (
      0 => 'toocheke',
      1 => 'comic',
      2 => 'webcomic',
      3 => 'manga',
    ),
    'textdomain' => 'toocheke-companion',
    'editorScript' => 'toocheke-companion-blocks',
    'supports' => 
    array (
      'html' => false,
      'anchor' => true,
      'align' => 
      array (
        0 => 'wide',
        1 => 'full',
      ),
      'color' => 
      array (
        'text' => true,
        'background' => true,
        'link' => true,
      ),
      'spacing' => 
      array (
        'margin' => true,
        'padding' => true,
      ),
      'typography' => 
      array (
        'fontSize' => true,
        'lineHeight' => true,
      ),
    ),
  ),
);
