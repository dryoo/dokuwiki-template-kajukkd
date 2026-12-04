<?php

/**
 * Template Functions
 *
 * This file provides template specific custom functions that are
 * not provided by the DokuWiki core.
 * It is common practice to start each function with an underscore
 * to make sure it won't interfere with future core functions.
 */

// must be run from within DokuWiki
if (!defined('DOKU_INC')) die();

function _tpl_usertools()
{
    /* the optional second parameter of tpl_action() switches between a link and a button,
     e.g. a button inside a <li> would be: tpl_action('edit', 0, 'li') */
    tpl_toolsevent('usertools', array(

        'profile'   => tpl_action('profile', 1, 'li', 1),
        'register'  => tpl_action('register', 1, 'li', 1),
        'login'     => tpl_action('login', 1, 'li', 1),
    ));
}

function _tpl_sitetools()
{
    tpl_toolsevent('sitetools', array(
        'recent'    => tpl_action('recent', 1, 'li', 1),
        'media'     => tpl_action('media', 1, 'li', 1),
        'index'     => tpl_action('index', 1, 'li', 1),
        'admin'     => tpl_action('admin', 1, 'li', 1),
    ));
}

function _tpl_pagetools()
{
    tpl_toolsevent('pagetools', array(
        'edit'      => tpl_action('edit', 1, 'li', 1),
        'revisions' => tpl_action('revisions', 1, 'li', 1),
        'backlink'  => tpl_action('backlink', 1, 'li', 1),
        'subscribe' => tpl_action('subscribe', 1, 'li', 1),
        'revert'    => tpl_action('revert', 1, 'li', 1),
        'top'       => tpl_action('top', 1, 'li', 1),
    ));
}

function _tpl_detailtools()
{
    echo tpl_action('mediaManager', 1, 'li', 1);
    echo tpl_action('img_backto', 1, 'li', 1);
}

//
// Sidebar logo
//
function _tpl_logo($return = false)
{
    global $INFO;
    global $conf;
    global $ID;

    $logoSize = array();
    $logo = tpl_getMediaFile(array(':' . $INFO['namespace'] . ':logo.jpg', ':' . $INFO['namespace'] . ':logo.png',  ':logo.png', ':wiki:dokuwiki-128.png', ':wiki:logo.png', 'images/logo.png'), false, $logoSize);
    $out = '<div><img class="logo" src="' . $logo . '" alt="' . $conf['title'] . '" id="dokuwiki__top" accesskey="h" title="[H]" ></div>';

    $_nstartpage = $INFO['namespace'] . ':' . $conf['start'];
    if (page_exists($_nstartpage) && ($_nstartpage != $ID)) {
        $out = tpl_link(wl($_nstartpage, '', true),  $out, '', 1);
    } else {
        $out = tpl_link(wl('', '', true),  $out, '', 1);
    }
    if ($return) return $out;
    echo $out;
    return true;
}

//
// Left upper corner Icon
//
function _tpl_icon($return = false)
{
    global $INFO;
    global $conf;
    global $ID;

    $logoSize = array();
    $logo = tpl_getMediaFile(array(
        ':' . $INFO['namespace'] . ':icon.png',
        ':' . $INFO['namespace'] . ':logo.jpg',
        ':' . $INFO['namespace'] . ':logo.png',
        ':' . $INFO['namespace'] . ':logo.webp',
        ':logo.png',
        ':wiki:dokuwiki-128.png',
        ':wiki:logo.png',
        'images/logo.png'
    ), false, $logoSize);
    $out = '<div><img class="logo" src="' . $logo . '" alt="' . $conf['title'] . '" id="dokuwiki__top" accesskey="h" title="[H]" ></div>';
    // if namespace_start_page exist then go there or go to home
    $_nstartpage = $INFO['namespace'] . ':' . $conf['start'];
    if (page_exists($_nstartpage) && ($_nstartpage != $ID)) {
        $out = tpl_link(wl($_nstartpage, '', true),  $out, '', 1);
    } else {
        $out = tpl_link(wl('', '', true),  $out, '', 1);
    }
    if ($return) return $out;
    echo $out;
    return true;
}

//
//  Background Image
// 

function _tpl_background($return = false)
{
    global $INFO;
    $bg = ('background.jpg');
    $logoSize = array();
    $img = tpl_getMediaFile(array(
        ':' . $INFO['namespace'] . ':' . $bg,  // Namespace
        ':' . $bg,                             // Main
        'images/background.jpg'              // Plugin default
    ), true);
    $out = $img;
    if ($return) return $out;
    echo $out;
    return true;
}




function _tpl_title($return = false)
{
    global $INFO;
    global $conf;
    //strip_tags($conf['title'])
    $out = '<div class="text-center" >' . tpl_link(wl($INFO['namespace'] . ':' . $conf['start']), p_get_first_heading(':' . $INFO['namespace'] . ':' . $conf['start']), 'accesskey="h" title="[H]"', 1) . '</div>';
    if ($return) return $out;
    echo $out;
    return true;
}

function _tpl_userinfo($return = false)
{
    global $lang;
    /** @var Input $INPUT */
    global $INPUT;
    if ($INPUT->server->str('REMOTE_USER')) {
        // print $lang['loggedinas'].' '.userlink();
        if ($return) {
            return  userlink();
        } else {
            print userlink();
            return true;
        }
    }
    return false;
}

function  _tpl_smartbtn()
{
    global $INFO;
    global $conf;
    global $ACT;

    //echo $ACT;

    switch ($ACT) {
        case 'edit':

            tpl_actionlink('edit', '', '', ' &#xe909;'); // show

            break;
        case 'show':
            if ($INFO['editable'])
                tpl_actionlink('edit', '', '', ' &#xe907;'); //edit
            else
                tpl_actionlink('login', '', '', ' &#xe90f;'); //login
            break;
        default:
            tpl_actionlink('edit', '', '', ' &#xe909;'); // show
    }

    return false;
}

/**
 * likes 플러그인의 조회수·좋아요 바. 플러그인이 없으면 아무것도 출력하지 않는다.
 */
function _tpl_likes_bar($id)
{
    $helper = plugin_load('helper', 'likes');
    return $helper ? $helper->bar((string) $id) : '';
}

/**
 * openwikicomments 플러그인의 댓글 목록·입력 폼.
 * 문서에 ~~COMMENTS~~ 매크로가 있으면 그쪽에서 렌더하므로 중복 출력하지 않는다.
 */
function _tpl_comments_block($id)
{
    global $ACT, $INPUT;

    if ($ACT !== 'show' || $INPUT->str('do') !== '' || $id === '' || !page_exists($id)) {
        return '';
    }
    if (auth_quickaclcheck($id) < AUTH_READ) {
        return '';
    }

    $raw = @file_get_contents(wikiFN($id));
    if (is_string($raw) && strpos($raw, '~~COMMENTS~~') !== false) {
        return '';
    }

    $helper = plugin_load('helper', 'openwikicomments');
    if (!$helper) {
        return '';
    }

    try {
        return $helper->render_block((string) $id);
    } catch (Throwable $e) {
        return '';
    }
}
