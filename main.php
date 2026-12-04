<?php

/**
 * 
 * Dokuwiki template Kajukk Dark 
 *  
 * @link     https://dokuwiki.org/template:kajukkd
 * @author   S.C. Yoo <dryoo@live.com>
 * 
 * Based on DokuWiki Starter Template
 *
 * @link     http://dokuwiki.org/template:starter
 * @author   Anika Henke <anika@selfthinker.org>
 * @license  GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * 
 * Does not support IE9 
 * 
 * Open source
 * 
 *  Material Design Off Canvas Menu (the MIT license)
 *    https://github.com/callmenick/Material-Menu
 * 
 *  Minimal Hamburger Overlay Navigation Drawer In CSS
 *    https://www.cssscript.com/hamburger-overlay-navigation-drawer/
 * 
 *  GeShi Dark mode CSS from 
 *    https://cyberasylum.eu/how-to-change-geshi-stylesheet
 */

if (!defined('DOKU_INC')) die(); /* must be run from within DokuWiki */
@require_once(dirname(__FILE__) . '/tpl_functions.php'); /* include hook for template functions */


/* 문제점: 도쿠위키 관리자 설정에서 '도구 상자 숨기기' 옵션을 켜더라도, 이 코드(true 강제 할당) 때문에 무조건 도구 상자가 표시됩니다.
해결책: 나중에 설정 페이지에서 "왜 안 숨겨지지?" 하고 당황할 수 있으므로, 아래 주석 처리된 로직을 살리는 것이 좋습니다.
 */
//$showTools = true;
$showTools = !tpl_getConf('hideTools') || (tpl_getConf('hideTools') && !empty($_SERVER['REMOTE_USER']));
$showSidebar = page_findnearest($conf['sidebar']) && ($ACT == 'show');
//$sidebarElement = tpl_getConf('sidebarIsNav') ? 'nav' : 'aside';
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $conf['lang'] ?>" lang="<?php echo $conf['lang'] ?>" dir="<?php echo $lang['direction'] ?>" class="no-js" style="background-image: url('<?php if (!$INFO['ismobile']) echo _tpl_background(true); ?>');">

<head>
    <meta charset="UTF-8" />
    <title>
        <?php
        /* 페이지 제목: 문서 제목 → 문서 ID/사이트 제목 순으로 폴백 (빈 제목·콜론 방지) */
        $__ptitle = trim((string) p_get_first_heading($ID));
        if ($__ptitle === '') {
            $__ptitle = ($INFO['id'] === $conf['start'])
                ? trim(strip_tags($conf['title']))
                : ltrim((string) $INFO['id'], ':');
        }
        $__parts = [];
        if ($INFO['id'] === $conf['start']) {
            $__parts[] = trim(strip_tags($conf['tagline']));
        } else {
            if ($INFO['namespace'] !== '') {
                $__parts[] = trim((string) p_get_first_heading(':' . $INFO['namespace'] . ':' . $conf['start']));
            }
            $__parts[] = trim(strip_tags($conf['title']));
        }
        echo hsc($__ptitle);
        $__prev = $__ptitle;
        foreach ($__parts as $__part) {
            if ($__part !== '' && $__part !== $__prev) echo ' - ' . hsc($__part);
            $__prev = $__part;
        }
        ?>
    </title>
    <script>
        (function(H) {
            H.className = H.className.replace(/\bno-js\b/, 'js')
        })(document.documentElement)
    </script>
    <?php tpl_metaheaders() ?>
    <?php
    /* 사이트·페이지 공유 메타 (네이버/SNS) */
    $__site = trim(strip_tags($conf['title']));
    $__tag  = trim(strip_tags($conf['tagline']));
    $__id   = isset($INFO['id']) ? (string) $INFO['id'] : '';
    $__home = ($__id === '' || $__id === $conf['start']);
    $__pt   = isset($INFO['title']) ? trim(strip_tags($INFO['title'])) : '';
    if ($__pt === '') $__pt = trim(strip_tags((string) p_get_first_heading($ID)));
    $__desc = trim((string) tpl_getConf('og_description'));
    if ($__desc === '') $__desc = $__tag;
    if (!$__home && isset($INFO['meta']['description']['abstract'])) {
        $__a = trim($INFO['meta']['description']['abstract']);
        if ($__a !== '') $__desc = $__a;
    }
    $__desc = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $__desc)));
    if (mb_strlen($__desc) > 110) $__desc = mb_substr($__desc, 0, 107) . '…';
    $__ogtitle = $__home ? ($__site . ' — ' . $__tag) : ($__pt !== '' ? $__pt . ' · ' . $__site : $__site);
    $__url = $__home ? DOKU_URL : wl($__id, '', true);
    ?>
    <meta name="description" content="<?php echo hsc($__desc) ?>" />
    <meta property="og:type" content="<?php echo $__home ? 'website' : 'article' ?>" />
    <meta property="og:site_name" content="<?php echo hsc($__site) ?>" />
    <meta property="og:locale" content="ko_KR" />
    <meta property="og:title" content="<?php echo hsc($__ogtitle) ?>" />
    <meta property="og:description" content="<?php echo hsc($__desc) ?>" />
    <meta property="og:url" content="<?php echo hsc($__url) ?>" />
    <meta name="twitter:title" content="<?php echo hsc($__ogtitle) ?>" />
    <meta name="twitter:description" content="<?php echo hsc($__desc) ?>" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.7.0/build/styles/default.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/wan2land/d2coding/d2coding-full.css" />
    <?php
    /* 
     * support for https://www.dokuwiki.org/plugin:adultcontent
     */
    if (($ACT == "show") || ($ACT == "showtag")) $noadsense = false;
    else $noadsense = true;
    if (p_get_metadata($ID, "adult")) $noadsense = true;
    /* 
     *  support for https://github.com/tatewake/dokuwiki-plugin-googleads/
     */
    if (($ACT != "edit") && (!$noadsense)) :
        if (file_exists(DOKU_PLUGIN . 'googleads/code.php')) include_once(DOKU_PLUGIN . 'googleads/code.php');
        if (function_exists('gads_code')) gads_code();
    endif;
    ?>
    <!-- <link rel="preload" as="font" crossorigin="crossorigin" type="font/woff2" href="myfont.woff2"> -->
    <!-- <link rel="stylesheet" href="lib/tpl/kajukkd/fonts/style.css"> -->
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <?php echo tpl_favicon(array('favicon', 'mobile')) ?>
    <?php tpl_includeFile('meta.html') ?>
</head>

<body data-page-id="<?php echo hsc($INFO['id'] ?? ''); ?>">
    <?php /* the "dokuwiki__top" id is needed somewhere at the top, because that's where the "back to top" button/link links to */ ?>
    <?php /* tpl_classes() provides useful CSS classes; if you choose not to use it, the 'dokuwiki' class at least
             should always be in one of the surrounding elements (e.g. plugins and templates depend on it) */ ?>
    <div id="dokuwiki__site">
        <div id="dokuwiki__top" class=" site <?php echo tpl_classes(); ?> 
        <?php
        // echo ($showSidebar) ? 'hasSidebar' : ''; 
        ?>">
            <!-- ********** HEADER ********** -->
            <header id="dokuwiki__header">
                <!-- <div class="pa d"> -->
                <?php tpl_includeFile('header.html') ?>
                <div class="headings">
                  
                        <?php // tpl_link(wl(), '<img src="' . _tpl_logo(). '" alt="' . $conf['title'] . '" />', 'id="dokuwiki__top" accesskey="h" title="[H]"')  
                        ?>
                        <?php _tpl_icon() ?>
                        <div class="clearer"></div>
                </div>
                <?php tpl_searchform() ?>
                <div id="smartbtn" class="tools">
                    <?php //if ($INFO['userinfo'] != "") : /* If logged-in */

                    ?>
                    <?php _tpl_smartbtn(); ?>


                    <?php  /* if (!empty($_SERVER['REMOTE_USER'])) {
                        echo '<div class="user">';

                        tpl_actionlink('edit', '', '', ' &#xe90f;');
                        //echo  "title='". _tpl_userinfo(true)."'>";

                        echo '</div>';
                    } else {
                        echo '<div class="login">';
                        tpl_actionlink('login', '', '', ' &#xe90f;');
                        echo '</div>';
                    } */
                    ?>
                    <!--- usertools were here -->
                </div>
                <!--   <div class="clearer"></div>



                <div class="clearer"></div>
                <hr class="a11y" /> -->
                <!-- </div> -->
            </header><!-- /header -->
            <ul class="a11y skip">
                <li><a href="#dokuwiki__content"><?php echo $lang['skip_to_content'] ?></a></li>
            </ul>
            <div class="wrapper">

                <?php html_msgarea() /* occasional error and info messages on top of the page */ ?>
                <!-- ********** CONTENT ********** -->

                <main id="dokuwiki__content">
                    <div class="pad">
                        <?php tpl_flush() /* flush the output buffer */ ?>
                        <!-- BREADCRUMBS -->
                        <?php if ($conf['breadcrumbs']) { ?>
                            <div class="breadcrumbs"><?php tpl_breadcrumbs() ?></div>
                        <?php } ?>
                        <?php if ($conf['youarehere']) { ?>
                            <div class="breadcrumbs"><?php tpl_youarehere() ?></div>
                        <?php } ?>
                        <?php tpl_includeFile('pageheader.html') ?>


                        <div class="page">
                            <!-- wikipage start -->
                            <?php tpl_content() /* the main content */ ?>
                            <!-- wikipage stop -->
                            <?php echo _tpl_likes_bar($INFO['id']); ?>
                            <?php echo _tpl_comments_block($INFO['id']); ?>
                            <div class="clearer"></div>
                        </div>



                        <?php tpl_flush() ?>
                        <?php tpl_includeFile('pagefooter.html') ?>

                        <?php /*Backlinks 참조문서 출력*/
                        if ((ft_backlinks($ID) != null) &&
                            (strrchr(':' . $INFO['id'], ":") != ":" . $conf['start'])
                            && (($ACT == 'edit') or ($ACT == 'preview') or ($ACT == "show"))
                        ) print '<h2>' . $lang['btn_backlink'] . '</h2>' .
                            p_render('xhtml', p_get_instructions('{{backlinks>.}}'), $info);
                        ?>

                        <?php /* disqus */
                        global $ACT;
                        if ($ACT == 'show') {
                            $disqus = &plugin_load('syntax', 'disqus');
                            if ($disqus) echo $disqus->_disqus($shortname);
                        }
                        ?>
                    </div>
                </main><!-- /content -->

                <div class="clearer"></div>
                <hr class="a11y" />

                <!-- PAGE ACTIONS -->
                <?php if ($showTools) : ?>


                    <!---------https://www.cssscript.com/hamburger-overlay-navigation-drawer/ ------------>
                    <nav id="dokuwiki__pagetools" class="mh-menu-wrap " aria-labelledby="dokuwiki__pagetools_heading">

                        <input name="chktgl" type="checkbox" class="toggler " />
                        <div class="hamburger">
                            <div></div>
                        </div>
                        <div class="mh-menu ">
                            <div class="">

                                <h3 class="a11y" id="dokuwiki__pagetools_heading"><?php echo $lang['page_tools'] ?></h3>
                                <ul>
                                    <?php if (file_exists(DOKU_INC . 'inc/Menu/PageMenu.php')) {
                                        echo (new \dokuwiki\Menu\PageMenu())->getListItems('action ', false);
                                    } else {
                                        _tpl_pagetools();
                                    } ?>
                                    <li class="mm-random-head" aria-hidden="true">랜덤</li>
                                    <li class="action">
                                        <a href="<?php echo wl($INFO['id'], ['do' => 'nsrandompage']); ?>"
                                           title="현재 네임스페이스에서 무작위 문서 열기">
                                            <span>네임스페이스 랜덤</span>
                                            <svg class="mm-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 aria-hidden="true">
                                                <polyline points="16 3 21 3 21 8"/>
                                                <line x1="4" y1="20" x2="21" y2="3"/>
                                                <polyline points="21 16 21 21 16 21"/>
                                                <line x1="15" y1="15" x2="21" y2="21"/>
                                                <line x1="4" y1="4" x2="9" y2="9"/>
                                            </svg>
                                        </a>
                                    </li>
                                    <li class="action">
                                        <a href="<?php echo wl($INFO['id'], ['do' => 'randompage']); ?>"
                                           title="사이트 전체에서 무작위 문서 열기">
                                            <span>사이트 전체 랜덤</span>
                                            <svg class="mm-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 aria-hidden="true">
                                                <circle cx="12" cy="12" r="9"/>
                                                <line x1="3" y1="12" x2="21" y2="12"/>
                                                <path d="M12 3a15 15 0 0 1 4 9 15 15 0 0 1-4 9 15 15 0 0 1-4-9 15 15 0 0 1 4-9z"/>
                                            </svg>
                                        </a>
                                    </li>
                                    <li class="action">
                                        <a id="theme-toggle" href="#" aria-label="테마 전환">
                                            <span id="theme-text">다크 모드로 보기</span>
                                            <span class="icon" id="theme-icon">☀️</span>
                                        </a>
                                    </li>
                                </ul>

                            </div>
                        </div>
                    </nav>

                <?php endif; ?>
            </div><!-- /wrapper -->

            <!-- ********** FOOTER ********** -->
            <footer id="dokuwiki__footer">
                <div class="pad">
                    <?php tpl_license('button') /* content license, parameters: img=*badge|button|0, imgonly=*0|1, return=*0|1 */ ?>
                    <div class="doc"><?php tpl_pageinfo() /* 'Last modified' etc */ ?></div>
                    <?php tpl_includeFile('footer.html') ?>
                </div>
            </footer><!-- /footer -->


        </div>
    </div><!-- /site -->
    <!--- 메뉴~~    --->
    <div class="mm-menu-bg"></div>
    <button id="mm-menu-toggle" class="mm-menu-toggle">Toggle Menu</button>

    <nav id="mm-menu" class="mm-menu">

        <!-- ********** ASIDE ********** -->
        <?php // if ($showSidebar) : 
        ?>
        <nav id="dokuwiki__aside" aria-label="<?php echo $lang['sidebar'] ?>">
            <div class="mm-menu__header text-center">
                <?php _tpl_logo(); ?>
                <?php _tpl_title(); ?>
                <!---- Tag Line ---->
                <?php if ($conf['tagline']) : ?>
                    <p class="claim"><?php echo $conf['tagline'] ?></p>
                <?php endif ?>
            </div>


            <!-- SITE TOOLS -->
            <nav id="dokuwiki__sitetools" aria-labelledby="dokuwiki__sitetools_heading">
                <h3 class="a11y" id="dokuwiki__sitetools_heading"><?php echo $lang['site_tools'] ?></h3>

                <?php
                // mobile menu (combines all menus in one dropdown)
                // if (file_exists(DOKU_INC . 'inc/Menu/MobileMenu.php')) {
                //     echo (new \dokuwiki\Menu\MobileMenu())->getDropdown($lang['tools']);
                // } else {
                //   tpl_actiondropdown($lang['tools']);
                // }
                ?>
                <ul>
                    <?php if (file_exists(DOKU_INC . 'inc/Menu/SiteMenu.php')) {
                        echo (new \dokuwiki\Menu\SiteMenu())->getListItems('action ', false);
                    } else {
                        _tpl_sitetools();
                    } ?>
                </ul>
            </nav>
            <!-- USER TOOLS -->
            <?php if ($conf['useacl']) : //&& $showTools 
            ?>
                <nav id="dokuwiki__usertools" aria-labelledby="dokuwiki__usertools_heading">
                    <h3 class="a11y" id="dokuwiki__usertools_heading"><?php echo $lang['user_tools'] ?></h3>
                    <ul>
                        <?php if (file_exists(DOKU_INC . 'inc/Menu/UserMenu.php')) {
                            /* the first parameter is for an additional class, the second for if SVGs should be added */
                            echo (new \dokuwiki\Menu\UserMenu())->getListItems('action ', false);
                        } else {
                            /* tool menu before Greebo */
                            _tpl_usertools();
                        } ?>


                    </ul>
                </nav>
            <?php endif ?>
            <div class="pad aside include group">
                <?php tpl_includeFile('sidebarheader.html') ?>
                <?php tpl_include_page($conf['sidebar'], 1, 1) /* includes the nearest sidebar page */ ?>
                <?php tpl_includeFile('sidebarfooter.html') ?>
                <div class="clearer"></div>
            </div>
        </nav><!-- /aside -->
        <?php // endif; 
        ?>

    </nav><!-- /nav -->
    <div class="no"><?php tpl_indexerWebBug() /* provide DokuWiki housekeeping, required in all templates */ ?></div>
    <div id="screen__mode" class="no"></div><?php /* helper to detect CSS media query in script.js */ ?>
</body>

</html>
