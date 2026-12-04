const themeToggleButton = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');
const themeText = document.getElementById('theme-text');
const bodyElement = document.body;


// 로딩 시 깜빡임 방지를 위해 초기에 no-transition 클래스 추가
bodyElement.classList.add('no-transition');

// 현재 테마를 적용하고 UI를 업데이트하는 함수
function applyTheme(theme) {
    bodyElement.classList.remove('light-theme', 'dark-theme'); // 기존 테마 클래스 제거

    if (theme === 'dark') {
        bodyElement.classList.add('dark-theme');
        themeIcon.textContent = '💡'; // 라이트 모드 아이콘 (예시)
        themeText.textContent = '라이트 ';
    } else {
        bodyElement.classList.add('light-theme');
        themeIcon.textContent = '🌙'; // 다크 모드 아이콘 (예시)
        themeText.textContent = '다크';
    }
    // 실제 아이콘을 사용한다면 src나 클래스를 변경
}

// 저장된 테마 또는 시스템 설정을 기반으로 초기 테마를 로드하는 함수
function loadInitialTheme() {
    if (!themeToggleButton || !themeIcon || !themeText) return;
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme) {
        applyTheme(savedTheme);
    } else {
        applyTheme(prefersDark ? 'dark' : 'light');
    }

    // 초기 테마 적용 후에는 트랜지션 활성화
    // 약간의 딜레이를 주어 초기 렌더링과 트랜지션 분리
    requestAnimationFrame(() => {
        bodyElement.classList.remove('no-transition');
    });
}

// 테마 토글 버튼 클릭 이벤트 리스너 (버튼이 없는 스킨 변형에서는 건너뜀)
if (themeToggleButton && themeIcon && themeText) {
themeToggleButton.addEventListener('click', (event) => {
    event.preventDefault();

    let currentThemeIsDark = bodyElement.classList.contains('dark-theme');

    // 만약 클래스가 없고 시스템이 다크모드면, 현재를 다크로 간주
    if (!bodyElement.classList.contains('light-theme') && !bodyElement.classList.contains('dark-theme')) {
        currentThemeIsDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    }

    const newTheme = currentThemeIsDark ? 'light' : 'dark';
    applyTheme(newTheme);
    localStorage.setItem('theme', newTheme); // 선택한 테마를 localStorage에 저장
});
}

// 시스템 테마 변경 감지 (사용자가 수동으로 테마를 설정하지 않았을 경우에만 반응하도록 개선 가능)
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    if (!themeToggleButton || !themeIcon || !themeText) return;
    // 사용자가 명시적으로 테마를 선택하지 않았을 때만 시스템 변경에 따라 테마 자동 변경
    if (!localStorage.getItem('theme')) {
        applyTheme(e.matches ? 'dark' : 'light');
    }
});

// 페이지 로드 시 초기 테마 설정
document.addEventListener('DOMContentLoaded', loadInitialTheme);


! function (a) {
    "use strict";

    function b() {
        var a, b = document.createElement("fakeelement"),
            c = {
                transition: "transitionend",
                OTransition: "oTransitionEnd",
                MozTransition: "transitionend",
                WebkitTransition: "webkitTransitionEnd"
            }

            ;
        for (a in c)
            if (void 0 !== b.style[a]) return c[a]
    }

    function c(b) {
        var c = 0,
            d = 0;
        if (!b) var b = a.event;
        return b.pageX || b.pageY ? (c = b.pageX, d = b.pageY) : (b.clientX || b.clientY) && (c = b.clientX + document.body.scrollLeft + document.documentElement.scrollLeft, d = b.clientY + document.body.scrollTop + document.documentElement.scrollTop), {
            x: c,
            y: d
        }
    }

    function d(b) {
        var c = b.getBoundingClientRect(),
            d = document.body,
            e = document.documentElement,
            f = a.pageYOffset || e.scrollTop || d.scrollTop,
            g = a.pageXOffset || e.scrollLeft || d.scrollLeft,
            h = e.clientTop || d.clientTop || 0,
            i = e.clientLeft || d.clientLeft || 0,
            j = c.top + f - h,
            k = c.left + g - i;
        return {
            x: Math.round(k),
            y: Math.round(j)
        }
    }

    class e {
        constructor() {
            this.body = document.body, this.dokuwiki__site = document.querySelector("#dokuwiki__site"), this.toggle = document.querySelector("#mm-menu-toggle"), this.menu = document.querySelector("#mm-menu"), this.menuItems = this.menu.querySelectorAll("li"), this.menuItemLinks = this.menu.querySelectorAll("a"), this.menuPosition = "off", this.mask = document.createElement("div"), this.mask.className = "mm-menu-mask", document.body.appendChild(this.mask), this._init();
        }
        _init() {
            this._initToggleEvents(), this._initItemTransitions(), this._initTouchEffect(), this._initMaskEvents();
        }
        _initToggleEvents() {
            var a = this;
            this.toggle.addEventListener("click", function () {
                "off" == a.menuPosition ? a._toggleMenuOn() : a._toggleMenuOff();
            });
        }
        _toggleMenuOn() {
            var a = this;
            this.body.classList.add("mm-menu-open"), this.dokuwiki__site.classList.add("mm-menu-open"), this.toggle.classList.add("active"), this.menu.classList.add("active");
            for (var b = 0; b < a.menuItems.length; b++) {
                var c = a.menuItems[b];
                ! function (a) {
                    a.classList.add("in-view");
                }(c);
            }
            this.mask.classList.add("active"), this.menuPosition = "on";
        }
        _toggleMenuOff() {
            var a = this;
            this.body.classList.remove("mm-menu-open"), this.dokuwiki__site.classList.remove("mm-menu-open"), this.toggle.classList.remove("active"), this.menu.classList.remove("active");
            for (var b = 0; b < a.menuItems.length; b++) {
                var c = a.menuItems[b];
                ! function (a) {
                    a.classList.remove("in-view");
                }(c);
            }
            this.mask.classList.remove("active"), this.menuPosition = "off";
        }
        _initItemTransitions() {
            for (var a = this.menuItems.length, b = 0; a > b; b++) {
                var c = b + 1,
                    d = this.menuItems[b];
                this._itemTransitionHandler(d, c);
            }
        }
        _itemTransitionHandler(a, b) {
            a.classList.add("item-" + b);
        }
        _initTouchEffect() {
            for (var a = this.menuItemLinks.length, b = 0; a > b; b++) {
                var c = this.menuItemLinks[b];
                this._touchEffectHandler(c);
            }
        }
        _touchEffectHandler(a) {
            /*  var b = a.offsetWidth,
                  e = a.offsetHeight,
                  g = 2 * Math.max(b, e),
                  h = document.createElement("span");
              h.className = "mm-menu__link--touch-effect", h.style.width = g + "px", h.style.height = g + "px", a.insertBefore(h, a.firstChild), a.addEventListener("click", function(a) {
                  var b = c(a).x - d(this).x,
                      e = c(a).y - d(this).y;
                  h.style.top = e + "px", h.style.left = b + "px", h.style.marginTop = -(g / 2) + "px", h.style.marginLeft = -(g / 2) + "px", h.classList.add("animating");
              }), h.addEventListener(f, function() {
                  this.classList.remove("animating");
              }); */
        }
        _initMaskEvents() {
            var a = this;
            this.mask.addEventListener("click", function (b) {
                b.preventDefault(), "on" == a.menuPosition ? a._toggleMenuOff() : !1;
            });
        }
    }
    var f = b();
    a.Menu = e
}
    (window);


// 메뉴 초기화: #mm-menu 등이 없는 레이아웃에서도 나머지 스크립트가 죽지 않게 가드
var mmMenuElement = document.getElementById('mm-menu');
var mmToggleElement = document.getElementById('mm-menu-toggle');
var mmSiteElement = document.getElementById('dokuwiki__site');
var menu = (mmMenuElement && mmToggleElement && mmSiteElement) ? new Menu : null;

/***
 * 
 * Auto - Hide top menu
 * 
 */
var prevScrollpos = window.pageYOffset;
window.onscroll = function () {
    var header = document.getElementById("dokuwiki__header");
    if (!header) return;
    var currentScrollPos = window.pageYOffset;
    if ((prevScrollpos > currentScrollPos) || (window.pageYOffset <= 0)) {
        header.style.top = "0";
    } else {
        header.style.top = "-50px";
    }
    prevScrollpos = currentScrollPos;
}
    ;

/**
 *  We handle several device classes based on browser width.
 *
 *  - desktop:   > __tablet_width__ (as set in style.ini)
 *  - mobile:
 *    - tablet   <= __tablet_width__
 *    - phone    <= __phone_width__
 */

var device_class = ''; // not yet known
var device_classes = 'desktop mobile tablet phone';

function tpl_dokuwiki_mobile() {

    // the z-index in mobile.css is (mis-)used purely for detecting the screen mode here
    var screen_mode = jQuery('#screen__mode').css('z-index') + '';

    // determine our device pattern
    // TODO: consider moving into dokuwiki core
    switch (screen_mode) {
        case '1':
            if (device_class.match(/tablet/)) return;
            device_class = 'mobile tablet';
            break;
        case '2':
            if (device_class.match(/phone/)) return;
            device_class = 'mobile phone';
            break;
        default:
            if (device_class == 'desktop') return;
            device_class = 'desktop';
    }

    jQuery('html').removeClass(device_classes).addClass(device_class);

    // handle some layout changes based on change in device
    var $handle = jQuery('#dokuwiki__aside h3.toggle');
    var $toc = jQuery('#dw__toc h3');

    if (device_class == 'desktop') {
        // reset for desktop mode
        if ($handle.length) {
            $handle[0].setState(1);
            $handle.hide();
        }
        if ($toc.length) {
            $toc[0].setState(1);
        }
    }
    if (device_class.match(/mobile/)) {
        // toc and sidebar hiding
        if ($handle.length) {
            $handle.show();
            $handle[0].setState(-1);
        }
        if ($toc.length) {
            $toc[0].setState(-1);
        }
    }
}

jQuery(function () {
    var resizeTimer;
    dw_page.makeToggle('#dokuwiki__aside h3.toggle', '#dokuwiki__aside div.content');

    tpl_dokuwiki_mobile();
    jQuery(window).on('resize',
        function () {
            if (resizeTimer) clearTimeout(resizeTimer);
            resizeTimer = setTimeout(tpl_dokuwiki_mobile, 200);
        }
    );



    // blur when clicked
    jQuery('#dokuwiki__pagetools div.tools>ul>li>a').on('click', function () {
        this.blur();
    });
});
