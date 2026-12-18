<?php

return [
	'testShouldReturnSameWhenNoPicture' => [
		'config'   => [
			'noscript_filter' => true,
		],
		'original' => file_get_contents( RLL_COMMON_ROOT . 'Tests/Fixtures/Image/noimage.html' ),
		'expected' => file_get_contents( RLL_COMMON_ROOT . 'Tests/Fixtures/Image/noimage.html' ),
	],
	'testShouldReturnPicturesLazyloaded' => [
		'config'   => [
			'noscript_filter' => true,
		],
		'original' => file_get_contents( RLL_COMMON_ROOT . 'Tests/Fixtures/Image/pictures.html' ),
		'expected' => file_get_contents( RLL_COMMON_ROOT . 'Tests/Fixtures/Image/pictureslazyloaded.html' ),
	],
	'testShouldReturnPicturesLazyloadedNoFallback' => [
		'config'   => [
			'noscript_filter' => false,
		],
		'original' => file_get_contents( RLL_COMMON_ROOT . 'Tests/Fixtures/Image/pictures.html' ),
		'expected' => file_get_contents( RLL_COMMON_ROOT . 'Tests/Fixtures/Image/pictureslazyloadednofallback.html' ),
	],
	'testShouldReturnSameWhenPictureImgIsDataUri' => [
		'config'   => [
			'noscript_filter' => true,
		],
		'original' => '<picture><source srcset="https://example.org/image.webp" type="image/webp"><source srcset="https://example.org/image.jpg"><img src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="lqip"></picture>',
		'expected' => '<picture><source srcset="https://example.org/image.webp" type="image/webp"><source srcset="https://example.org/image.jpg"><img src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="lqip"></picture>',
	],
];
