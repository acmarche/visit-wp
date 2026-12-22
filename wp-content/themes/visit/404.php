<?php

namespace VisitMarche\ThemeWp;

use VisitMarche\ThemeWp\Lib\Twig;

get_header();

Twig::renderNotFoundPage('');

get_footer();
