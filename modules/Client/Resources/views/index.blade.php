<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI">

    <title>AgrisCloud</title>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">

    <!-- Fonts -->
    <link href="http://agris.test/css/gfonts.css" rel="stylesheet">

    <!-- Icons -->
    <link href="http://agris.test/argon/vendor/nucleo/css/nucleo.css" rel="stylesheet">
    <link href="http://agris.test/argon/vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <!-- Argon CSS -->
    <link type="text/css" href="http://agris.test/argon/css/argon.css?v=1.0.0" rel="stylesheet">
    <!-- Argon CSS -->
    <link type="text/css" href="http://agris.test/custom/css/custom.css" rel="stylesheet">
    <!-- Select2 -->
    <link type="text/css" href="http://agris.test/custom/css/select2.min.css" rel="stylesheet">

    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="http://agris.test/vendor/jasny/css/jasny-bootstrap.min.css">
    <!-- Flatpickr datepicker -->
    <link rel="stylesheet" href="http://agris.test/vendor/flatpickr/flatpickr.min.css">

    <!-- Font Awesome Icons -->
    <link href="http://agris.test/argonfront/css/font-awesome.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        integrity="sha384-mQ93GR66B00ZXjt0YO5KlohRA5SY7B2c0pZw6B8PVIa/1qI4lyL/G5S25MpqG5u" crossorigin="anonymous">

    <!-- Lottie -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>


    <!-- Range datepicker -->
    <link rel="stylesheet" type="text/css" href="http://agris.test/vendor/daterangepicker/daterangepicker.css">

    <!-- Web Application Manifest -->
    <link rel="manifest" href="http://agris.test/manifest.json">
    <!-- Chrome for Android theme color -->
    <meta name="theme-color" content="#000000">

    <!-- Add to homescreen for Chrome on Android -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="AgrisCloud">
    <link rel="icon" sizes="256x256" href="android-chrome-256x256.png">

    <!-- Add to homescreen for Safari on iOS -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="AgrisCloud">
    <link rel="apple-touch-icon" href="android-chrome-256x256.png">


    <link href="/images/icons/splash-750x1334.png"
        media="(device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-1242x2208.png"
        media="(device-width: 621px) and (device-height: 1104px) and (-webkit-device-pixel-ratio: 3)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-1125x2436.png"
        media="(device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-828x1792.png"
        media="(device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-1242x2688.png"
        media="(device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 3)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-1536x2048.png"
        media="(device-width: 768px) and (device-height: 1024px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-1668x2224.png"
        media="(device-width: 834px) and (device-height: 1112px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-1668x2388.png"
        media="(device-width: 834px) and (device-height: 1194px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image">
    <link href="/images/icons/splash-2048x2732.png"
        media="(device-width: 1024px) and (device-height: 1366px) and (-webkit-device-pixel-ratio: 2)"
        rel="apple-touch-startup-image">

    <!-- Tile for Win8 -->
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="android-chrome-256x256.png">

    <script type="text/javascript">
        // Initialize the service worker
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/serviceworker.js', {
                scope: '.'
            }).then(function (registration) {
                // Registration was successful

            }, function (err) {
                // registration failed :(

            });
        }
    </script> <!-- CSS Files -->

    <link rel="stylesheet" href="http://agris.test/vendor/intltelinput/build/css/intlTelInput.css">
    <style type="text/css">
        .iti__flag {
            background-image: url("/vendor/intltelinput/build/img/flags.png");
        }

        @media (-webkit-min-device-pixel-ratio: 2),
        (min-resolution: 192dpi) {
            .iti__flag {
                background-image: url("/vendor/intltelinput/build/img/flags@2x.png");
            }
        }
    </style>

    <script src="http://agris.test/vendor/intltelinput/build/js/intlTelInput.js"></script>
    <script src="http://agris.test/vendor/intltelinput/build/js/utils.js"></script>
    <script>
        var defCountry = "US";
        function initPhone(name) {
            var input = document.querySelector("input[name='" + name + "']");
            if (input != null) {
                var iti = window.intlTelInput(input, {
                    nationalMode: true,
                    hiddenInput: name,
                    //customContainer:"form-controls",
                    autoHideDialCode: true,
                    separateDialCode: true,
                    autoPlaceholder: "aggressive",
                    initialCountry: defCountry,
                    utilsScript: "/vendor/intltelinput/build/js/utils.js",
                });


                var reset = function () {
                    input.classList.remove("error");
                    setTheHidden();
                };

                var setTheHidden = function () {
                    var theHidden = document.querySelector("input[type=hidden][name='" + name + "']");
                    theHidden.value = iti.getSelectedCountryData().dialCode + input.value;
                    console.log(theHidden.value);
                }


                input.addEventListener('change', reset);
                input.addEventListener('keyup', reset);

                input.addEventListener("countrychange", function () {
                    setTheHidden();
                });

                setTheHidden();

            }
        }
        setTimeout(() => {
            initPhone('whatsapp_phone');
            initPhone('phone');
            initPhone('phone_owner');
            initPhone('phone_number');
            //initPhone('phone_driver');


        }, 3000);

    </script>

    <!-- Custom CSS defined by admin -->
    <link type="text/css" href="http://agris.test/byadmin/back.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" property="stylesheet"
        href="//agris.test/_debugbar/assets/stylesheets?v=1702539964&amp;theme=auto" data-turbolinks-eval="false"
        data-turbo-eval="false">
    <script src="//agris.test/_debugbar/assets/javascript?v=1702539964" data-turbolinks-eval="false"
        data-turbo-eval="false"></script>
    <script data-turbo-eval="false">jQuery.noConflict(true);</script>
    <script> Sfdump = window.Sfdump || (function (doc) { var refStyle = doc.createElement('style'), rxEsc = /([.*+?^${}()|\[\]\/\\])/g, idRx = /\bsf-dump-\d+-ref[012]\w+\b/, keyHint = 0 <= navigator.platform.toUpperCase().indexOf('MAC') ? 'Cmd' : 'Ctrl', addEventListener = function (e, n, cb) { e.addEventListener(n, cb, false); }; refStyle.innerHTML = '.phpdebugbar pre.sf-dump .sf-dump-compact, .sf-dump-str-collapse .sf-dump-str-collapse, .sf-dump-str-expand .sf-dump-str-expand { display: none; }'; (doc.documentElement.firstElementChild || doc.documentElement.children[0]).appendChild(refStyle); refStyle = doc.createElement('style'); (doc.documentElement.firstElementChild || doc.documentElement.children[0]).appendChild(refStyle); if (!doc.addEventListener) { addEventListener = function (element, eventName, callback) { element.attachEvent('on' + eventName, function (e) { e.preventDefault = function () { e.returnValue = false; }; e.target = e.srcElement; callback(e); }); }; } function toggle(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className, arrow, newClass; if (/\bsf-dump-compact\b/.test(oldClass)) { arrow = '▼'; newClass = 'sf-dump-expanded'; } else if (/\bsf-dump-expanded\b/.test(oldClass)) { arrow = '▶'; newClass = 'sf-dump-compact'; } else { return false; } if (doc.createEvent && s.dispatchEvent) { var event = doc.createEvent('Event'); event.initEvent('sf-dump-expanded' === newClass ? 'sfbeforedumpexpand' : 'sfbeforedumpcollapse', true, false); s.dispatchEvent(event); } a.lastChild.innerHTML = arrow; s.className = s.className.replace(/\bsf-dump-(compact|expanded)\b/, newClass); if (recursive) { try { a = s.querySelectorAll('.' + oldClass); for (s = 0; s < a.length; ++s) { if (-1 == a[s].className.indexOf(newClass)) { a[s].className = newClass; a[s].previousSibling.lastChild.innerHTML = arrow; } } } catch (e) { } } return true; }; function collapse(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className; if (/\bsf-dump-expanded\b/.test(oldClass)) { toggle(a, recursive); return true; } return false; }; function expand(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className; if (/\bsf-dump-compact\b/.test(oldClass)) { toggle(a, recursive); return true; } return false; }; function collapseAll(root) { var a = root.querySelector('a.sf-dump-toggle'); if (a) { collapse(a, true); expand(a); return true; } return false; } function reveal(node) { var previous, parents = []; while ((node = node.parentNode || {}) && (previous = node.previousSibling) && 'A' === previous.tagName) { parents.push(previous); } if (0 !== parents.length) { parents.forEach(function (parent) { expand(parent); }); return true; } return false; } function highlight(root, activeNode, nodes) { resetHighlightedNodes(root); Array.from(nodes || []).forEach(function (node) { if (!/\bsf-dump-highlight\b/.test(node.className)) { node.className = node.className + ' sf-dump-highlight'; } }); if (!/\bsf-dump-highlight-active\b/.test(activeNode.className)) { activeNode.className = activeNode.className + ' sf-dump-highlight-active'; } } function resetHighlightedNodes(root) { Array.from(root.querySelectorAll('.sf-dump-str, .sf-dump-key, .sf-dump-public, .sf-dump-protected, .sf-dump-private')).forEach(function (strNode) { strNode.className = strNode.className.replace(/\bsf-dump-highlight\b/, ''); strNode.className = strNode.className.replace(/\bsf-dump-highlight-active\b/, ''); }); } return function (root, x) { root = doc.getElementById(root); var indentRx = new RegExp('^(' + (root.getAttribute('data-indent-pad') || ' ').replace(rxEsc, '\\$1') + ')+', 'm'), options = { "maxDepth": 1, "maxStringLength": 160, "fileLinkFormat": false }, elt = root.getElementsByTagName('A'), len = elt.length, i = 0, s, h, t = []; while (i < len) t.push(elt[i++]); for (i in x) { options[i] = x[i]; } function a(e, f) { addEventListener(root, e, function (e, n) { if ('A' == e.target.tagName) { f(e.target, e); } else if ('A' == e.target.parentNode.tagName) { f(e.target.parentNode, e); } else { n = /\bsf-dump-ellipsis\b/.test(e.target.className) ? e.target.parentNode : e.target; if ((n = n.nextElementSibling) && 'A' == n.tagName) { if (!/\bsf-dump-toggle\b/.test(n.className)) { n = n.nextElementSibling || n; } f(n, e, true); } } }); }; function isCtrlKey(e) { return e.ctrlKey || e.metaKey; } function xpathString(str) { var parts = str.match(/[^'"]+|['"]/g).map(function (part) { if ("'" == part) { return '"\'"'; } if ('"' == part) { return "'\"'"; } return "'" + part + "'"; }); return "concat(" + parts.join(",") + ", '')"; } function xpathHasClass(className) { return "contains(concat(' ', normalize-space(@class), ' '), ' " + className + " ')"; } addEventListener(root, 'mouseover', function (e) { if ('' != refStyle.innerHTML) { refStyle.innerHTML = ''; } }); a('mouseover', function (a, e, c) { if (c) { e.target.style.cursor = "pointer"; } else if (a = idRx.exec(a.className)) { try { refStyle.innerHTML = '.phpdebugbar pre.sf-dump .' + a[0] + '{background-color: #B729D9; color: #FFF !important; border-radius: 2px}'; } catch (e) { } } }); a('click', function (a, e, c) { if (/\bsf-dump-toggle\b/.test(a.className)) { e.preventDefault(); if (!toggle(a, isCtrlKey(e))) { var r = doc.getElementById(a.getAttribute('href').slice(1)), s = r.previousSibling, f = r.parentNode, t = a.parentNode; t.replaceChild(r, a); f.replaceChild(a, s); t.insertBefore(s, r); f = f.firstChild.nodeValue.match(indentRx); t = t.firstChild.nodeValue.match(indentRx); if (f && t && f[0] !== t[0]) { r.innerHTML = r.innerHTML.replace(new RegExp('^' + f[0].replace(rxEsc, '\\$1'), 'mg'), t[0]); } if (/\bsf-dump-compact\b/.test(r.className)) { toggle(s, isCtrlKey(e)); } } if (c) { } else if (doc.getSelection) { try { doc.getSelection().removeAllRanges(); } catch (e) { doc.getSelection().empty(); } } else { doc.selection.empty(); } } else if (/\bsf-dump-str-toggle\b/.test(a.className)) { e.preventDefault(); e = a.parentNode.parentNode; e.className = e.className.replace(/\bsf-dump-str-(expand|collapse)\b/, a.parentNode.className); } }); elt = root.getElementsByTagName('SAMP'); len = elt.length; i = 0; while (i < len) t.push(elt[i++]); len = t.length; for (i = 0; i < len; ++i) { elt = t[i]; if ('SAMP' == elt.tagName) { a = elt.previousSibling || {}; if ('A' != a.tagName) { a = doc.createElement('A'); a.className = 'sf-dump-ref'; elt.parentNode.insertBefore(a, elt); } else { a.innerHTML += ' '; } a.title = (a.title ? a.title + '\n[' : '[') + keyHint + '+click] Expand all children'; a.innerHTML += elt.className == 'sf-dump-compact' ? '<span>▶</span>' : '<span>▼</span>'; a.className += ' sf-dump-toggle'; x = 1; if ('sf-dump' != elt.parentNode.className) { x += elt.parentNode.getAttribute('data-depth') / 1; } } else if (/\bsf-dump-ref\b/.test(elt.className) && (a = elt.getAttribute('href'))) { a = a.slice(1); elt.className += ' ' + a; if (/[\[{]$/.test(elt.previousSibling.nodeValue)) { a = a != elt.nextSibling.id && doc.getElementById(a); try { s = a.nextSibling; elt.appendChild(a); s.parentNode.insertBefore(a, s); if (/^[@#]/.test(elt.innerHTML)) { elt.innerHTML += ' <span>▶</span>'; } else { elt.innerHTML = '<span>▶</span>'; elt.className = 'sf-dump-ref'; } elt.className += ' sf-dump-toggle'; } catch (e) { if ('&' == elt.innerHTML.charAt(0)) { elt.innerHTML = '…'; elt.className = 'sf-dump-ref'; } } } } } if (doc.evaluate && Array.from && root.children.length > 1) { root.setAttribute('tabindex', 0); SearchState = function () { this.nodes = []; this.idx = 0; }; SearchState.prototype = { next: function () { if (this.isEmpty()) { return this.current(); } this.idx = this.idx < (this.nodes.length - 1) ? this.idx + 1 : 0; return this.current(); }, previous: function () { if (this.isEmpty()) { return this.current(); } this.idx = this.idx > 0 ? this.idx - 1 : (this.nodes.length - 1); return this.current(); }, isEmpty: function () { return 0 === this.count(); }, current: function () { if (this.isEmpty()) { return null; } return this.nodes[this.idx]; }, reset: function () { this.nodes = []; this.idx = 0; }, count: function () { return this.nodes.length; }, }; function showCurrent(state) { var currentNode = state.current(), currentRect, searchRect; if (currentNode) { reveal(currentNode); highlight(root, currentNode, state.nodes); if ('scrollIntoView' in currentNode) { currentNode.scrollIntoView(true); currentRect = currentNode.getBoundingClientRect(); searchRect = search.getBoundingClientRect(); if (currentRect.top < (searchRect.top + searchRect.height)) { window.scrollBy(0, -(searchRect.top + searchRect.height + 5)); } } } counter.textContent = (state.isEmpty() ? 0 : state.idx + 1) + ' of ' + state.count(); } var search = doc.createElement('div'); search.className = 'sf-dump-search-wrapper sf-dump-search-hidden'; search.innerHTML = ' <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0<\/span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"\/><\/svg> <\/button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"\/><\/svg> <\/button> '; root.insertBefore(search, root.firstChild); var state = new SearchState(); var searchInput = search.querySelector('.sf-dump-search-input'); var counter = search.querySelector('.sf-dump-search-count'); var searchInputTimer = 0; var previousSearchQuery = ''; addEventListener(searchInput, 'keyup', function (e) { var searchQuery = e.target.value; /* Don't perform anything if the pressed key didn't change the query */ if (searchQuery === previousSearchQuery) { return; } previousSearchQuery = searchQuery; clearTimeout(searchInputTimer); searchInputTimer = setTimeout(function () { state.reset(); collapseAll(root); resetHighlightedNodes(root); if ('' === searchQuery) { counter.textContent = '0 of 0'; return; } var classMatches = ["sf-dump-str", "sf-dump-key", "sf-dump-public", "sf-dump-protected", "sf-dump-private",].map(xpathHasClass).join(' or '); var xpathResult = doc.evaluate('.//span[' + classMatches + '][contains(translate(child::text(), ' + xpathString(searchQuery.toUpperCase()) + ', ' + xpathString(searchQuery.toLowerCase()) + '), ' + xpathString(searchQuery.toLowerCase()) + ')]', root, null, XPathResult.ORDERED_NODE_ITERATOR_TYPE, null); while (node = xpathResult.iterateNext()) state.nodes.push(node); showCurrent(state); }, 400); }); Array.from(search.querySelectorAll('.sf-dump-search-input-next, .sf-dump-search-input-previous')).forEach(function (btn) { addEventListener(btn, 'click', function (e) { e.preventDefault(); -1 !== e.target.className.indexOf('next') ? state.next() : state.previous(); searchInput.focus(); collapseAll(root); showCurrent(state); }) }); addEventListener(root, 'keydown', function (e) { var isSearchActive = !/\bsf-dump-search-hidden\b/.test(search.className); if ((114 === e.keyCode && !isSearchActive) || (isCtrlKey(e) && 70 === e.keyCode)) { /* F3 or CMD/CTRL + F */ if (70 === e.keyCode && document.activeElement === searchInput) { /* * If CMD/CTRL + F is hit while having focus on search input, * the user probably meant to trigger browser search instead. * Let the browser execute its behavior: */ return; } e.preventDefault(); search.className = search.className.replace(/\bsf-dump-search-hidden\b/, ''); searchInput.focus(); } else if (isSearchActive) { if (27 === e.keyCode) { /* ESC key */ search.className += ' sf-dump-search-hidden'; e.preventDefault(); resetHighlightedNodes(root); searchInput.value = ''; } else if ((isCtrlKey(e) && 71 === e.keyCode) /* CMD/CTRL + G */ || 13 === e.keyCode /* Enter */ || 114 === e.keyCode /* F3 */) { e.preventDefault(); e.shiftKey ? state.previous() : state.next(); collapseAll(root); showCurrent(state); } } }); } if (0 >= options.maxStringLength) { return; } try { elt = root.querySelectorAll('.sf-dump-str'); len = elt.length; i = 0; t = []; while (i < len) t.push(elt[i++]); len = t.length; for (i = 0; i < len; ++i) { elt = t[i]; s = elt.innerText || elt.textContent; x = s.length - options.maxStringLength; if (0 < x) { h = elt.innerHTML; elt[elt.innerText ? 'innerText' : 'textContent'] = s.substring(0, options.maxStringLength); elt.className += ' sf-dump-str-collapse'; elt.innerHTML = '<span class=sf-dump-str-collapse>' + h + '<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span>' + '<span class=sf-dump-str-expand>' + elt.innerHTML + '<a class="sf-dump-ref sf-dump-str-toggle" title="' + x + ' remaining characters"> ▶</a></span>'; } } } catch (e) { } }; })(document); </script>
    <style>
        .phpdebugbar pre.sf-dump .sf-dump-compact,
        .sf-dump-str-collapse .sf-dump-str-collapse,
        .sf-dump-str-expand .sf-dump-str-expand {
            display: none;
        }
    </style>
    <style></style>
    <style>
        .phpdebugbar pre.sf-dump {
            display: block;
            white-space: pre;
            padding: 5px;
            overflow: initial !important;
        }

        .phpdebugbar pre.sf-dump:after {
            content: "";
            visibility: hidden;
            display: block;
            height: 0;
            clear: both;
        }

        .phpdebugbar pre.sf-dump span {
            display: inline;
        }

        .phpdebugbar pre.sf-dump a {
            text-decoration: none;
            cursor: pointer;
            border: 0;
            outline: none;
            color: inherit;
        }

        .phpdebugbar pre.sf-dump img {
            max-width: 50em;
            max-height: 50em;
            margin: .5em 0 0 0;
            padding: 0;
            background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAAAAAA6mKC9AAAAHUlEQVQY02O8zAABilCaiQEN0EeA8QuUcX9g3QEAAjcC5piyhyEAAAAASUVORK5CYII=) #D3D3D3;
        }

        .phpdebugbar pre.sf-dump .sf-dump-ellipsis {
            display: inline-block;
            overflow: visible;
            text-overflow: ellipsis;
            max-width: 5em;
            white-space: nowrap;
            overflow: hidden;
            vertical-align: top;
        }

        .phpdebugbar pre.sf-dump .sf-dump-ellipsis+.sf-dump-ellipsis {
            max-width: none;
        }

        .phpdebugbar pre.sf-dump code {
            display: inline;
            padding: 0;
            background: none;
        }

        .sf-dump-public.sf-dump-highlight,
        .sf-dump-protected.sf-dump-highlight,
        .sf-dump-private.sf-dump-highlight,
        .sf-dump-str.sf-dump-highlight,
        .sf-dump-key.sf-dump-highlight {
            background: rgba(111, 172, 204, 0.3);
            border: 1px solid #7DA0B1;
            border-radius: 3px;
        }

        .sf-dump-public.sf-dump-highlight-active,
        .sf-dump-protected.sf-dump-highlight-active,
        .sf-dump-private.sf-dump-highlight-active,
        .sf-dump-str.sf-dump-highlight-active,
        .sf-dump-key.sf-dump-highlight-active {
            background: rgba(253, 175, 0, 0.4);
            border: 1px solid #ffa500;
            border-radius: 3px;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-hidden {
            display: none !important;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper {
            font-size: 0;
            white-space: nowrap;
            margin-bottom: 5px;
            display: flex;
            position: -webkit-sticky;
            position: sticky;
            top: 5px;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>* {
            vertical-align: top;
            box-sizing: border-box;
            height: 21px;
            font-weight: normal;
            border-radius: 0;
            background: #FFF;
            color: #757575;
            border: 1px solid #BBB;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>input.sf-dump-search-input {
            padding: 3px;
            height: 21px;
            font-size: 12px;
            border-right: none;
            border-top-left-radius: 3px;
            border-bottom-left-radius: 3px;
            color: #000;
            min-width: 15px;
            width: 100%;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>.sf-dump-search-input-next,
        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>.sf-dump-search-input-previous {
            background: #F2F2F2;
            outline: none;
            border-left: none;
            font-size: 0;
            line-height: 0;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>.sf-dump-search-input-next {
            border-top-right-radius: 3px;
            border-bottom-right-radius: 3px;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>.sf-dump-search-input-next>svg,
        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>.sf-dump-search-input-previous>svg {
            pointer-events: none;
            width: 12px;
            height: 12px;
        }

        .phpdebugbar pre.sf-dump .sf-dump-search-wrapper>.sf-dump-search-count {
            display: inline-block;
            padding: 0 5px;
            margin: 0;
            border-left: none;
            line-height: 21px;
            font-size: 12px;
        }

        .phpdebugbar pre.sf-dump,
        .phpdebugbar pre.sf-dump .sf-dump-default {
            word-wrap: break-word;
            white-space: pre-wrap;
            word-break: normal
        }

        .phpdebugbar pre.sf-dump .sf-dump-num {
            font-weight: bold;
            color: #1299DA
        }

        .phpdebugbar pre.sf-dump .sf-dump-const {
            font-weight: bold
        }

        .phpdebugbar pre.sf-dump .sf-dump-str {
            font-weight: bold;
            color: #3A9B26
        }

        .phpdebugbar pre.sf-dump .sf-dump-note {
            color: #1299DA
        }

        .phpdebugbar pre.sf-dump .sf-dump-ref {
            color: #7B7B7B
        }

        .phpdebugbar pre.sf-dump .sf-dump-public {
            color: #000000
        }

        .phpdebugbar pre.sf-dump .sf-dump-protected {
            color: #000000
        }

        .phpdebugbar pre.sf-dump .sf-dump-private {
            color: #000000
        }

        .phpdebugbar pre.sf-dump .sf-dump-meta {
            color: #B729D9
        }

        .phpdebugbar pre.sf-dump .sf-dump-key {
            color: #3A9B26
        }

        .phpdebugbar pre.sf-dump .sf-dump-index {
            color: #1299DA
        }

        .phpdebugbar pre.sf-dump .sf-dump-ellipsis {
            color: #A0A000
        }

        .phpdebugbar pre.sf-dump .sf-dump-ns {
            user-select: none;
        }

        .phpdebugbar pre.sf-dump .sf-dump-ellipsis-note {
            color: #1299DA
        }
    </style>
    <style type="text/css" id="notify-bootstrap">
        .notifyjs-bootstrap-base {
            font-weight: bold;
            padding: 8px 15px 8px 14px;
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.5);
            background-color: #fcf8e3;
            border: 1px solid #fbeed5;
            -webkit-border-radius: 4px;
            -moz-border-radius: 4px;
            border-radius: 4px;
            white-space: nowrap;
            padding-left: 25px;
            background-repeat: no-repeat;
            background-position: 3px 7px;
        }

        .notifyjs-bootstrap-error {
            color: #B94A48;
            background-color: #F2DEDE;
            border-color: #EED3D7;
            background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAYAAACNiR0NAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAtRJREFUeNqkVc1u00AQHq+dOD+0poIQfkIjalW0SEGqRMuRnHos3DjwAH0ArlyQeANOOSMeAA5VjyBxKBQhgSpVUKKQNGloFdw4cWw2jtfMOna6JOUArDTazXi/b3dm55socPqQhFka++aHBsI8GsopRJERNFlY88FCEk9Yiwf8RhgRyaHFQpPHCDmZG5oX2ui2yilkcTT1AcDsbYC1NMAyOi7zTX2Agx7A9luAl88BauiiQ/cJaZQfIpAlngDcvZZMrl8vFPK5+XktrWlx3/ehZ5r9+t6e+WVnp1pxnNIjgBe4/6dAysQc8dsmHwPcW9C0h3fW1hans1ltwJhy0GxK7XZbUlMp5Ww2eyan6+ft/f2FAqXGK4CvQk5HueFz7D6GOZtIrK+srupdx1GRBBqNBtzc2AiMr7nPplRdKhb1q6q6zjFhrklEFOUutoQ50xcX86ZlqaZpQrfbBdu2R6/G19zX6XSgh6RX5ubyHCM8nqSID6ICrGiZjGYYxojEsiw4PDwMSL5VKsC8Yf4VRYFzMzMaxwjlJSlCyAQ9l0CW44PBADzXhe7xMdi9HtTrdYjFYkDQL0cn4Xdq2/EAE+InCnvADTf2eah4Sx9vExQjkqXT6aAERICMewd/UAp/IeYANM2joxt+q5VI+ieq2i0Wg3l6DNzHwTERPgo1ko7XBXj3vdlsT2F+UuhIhYkp7u7CarkcrFOCtR3H5JiwbAIeImjT/YQKKBtGjRFCU5IUgFRe7fF4cCNVIPMYo3VKqxwjyNAXNepuopyqnld602qVsfRpEkkz+GFL1wPj6ySXBpJtWVa5xlhpcyhBNwpZHmtX8AGgfIExo0ZpzkWVTBGiXCSEaHh62/PoR0p/vHaczxXGnj4bSo+G78lELU80h1uogBwWLf5YlsPmgDEd4M236xjm+8nm4IuE/9u+/PH2JXZfbwz4zw1WbO+SQPpXfwG/BBgAhCNZiSb/pOQAAAAASUVORK5CYII=);
        }

        .notifyjs-bootstrap-success {
            color: #468847;
            background-color: #DFF0D8;
            border-color: #D6E9C6;
            background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAYAAACNiR0NAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAutJREFUeNq0lctPE0Ecx38zu/RFS1EryqtgJFA08YCiMZIAQQ4eRG8eDGdPJiYeTIwHTfwPiAcvXIwXLwoXPaDxkWgQ6islKlJLSQWLUraPLTv7Gme32zoF9KSTfLO7v53vZ3d/M7/fIth+IO6INt2jjoA7bjHCJoAlzCRw59YwHYjBnfMPqAKWQYKjGkfCJqAF0xwZjipQtA3MxeSG87VhOOYegVrUCy7UZM9S6TLIdAamySTclZdYhFhRHloGYg7mgZv1Zzztvgud7V1tbQ2twYA34LJmF4p5dXF1KTufnE+SxeJtuCZNsLDCQU0+RyKTF27Unw101l8e6hns3u0PBalORVVVkcaEKBJDgV3+cGM4tKKmI+ohlIGnygKX00rSBfszz/n2uXv81wd6+rt1orsZCHRdr1Imk2F2Kob3hutSxW8thsd8AXNaln9D7CTfA6O+0UgkMuwVvEFFUbbAcrkcTA8+AtOk8E6KiQiDmMFSDqZItAzEVQviRkdDdaFgPp8HSZKAEAL5Qh7Sq2lIJBJwv2scUqkUnKoZgNhcDKhKg5aH+1IkcouCAdFGAQsuWZYhOjwFHQ96oagWgRoUov1T9kRBEODAwxM2QtEUl+Wp+Ln9VRo6BcMw4ErHRYjH4/B26AlQoQQTRdHWwcd9AH57+UAXddvDD37DmrBBV34WfqiXPl61g+vr6xA9zsGeM9gOdsNXkgpEtTwVvwOklXLKm6+/p5ezwk4B+j6droBs2CsGa/gNs6RIxazl4Tc25mpTgw/apPR1LYlNRFAzgsOxkyXYLIM1V8NMwyAkJSctD1eGVKiq5wWjSPdjmeTkiKvVW4f2YPHWl3GAVq6ymcyCTgovM3FzyRiDe2TaKcEKsLpJvNHjZgPNqEtyi6mZIm4SRFyLMUsONSSdkPeFtY1n0mczoY3BHTLhwPRy9/lzcziCw9ACI+yql0VLzcGAZbYSM5CCSZg1/9oc/nn7+i8N9p/8An4JMADxhH+xHfuiKwAAAABJRU5ErkJggg==);
        }

        .notifyjs-bootstrap-info {
            color: #3A87AD;
            background-color: #D9EDF7;
            border-color: #BCE8F1;
            background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAYAAACNiR0NAAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAB3RJTUUH3QYFAhkSsdes/QAAA8dJREFUOMvVlGtMW2UYx//POaWHXg6lLaW0ypAtw1UCgbniNOLcVOLmAjHZolOYlxmTGXVZdAnRfXQm+7SoU4mXaOaiZsEpC9FkiQs6Z6bdCnNYruM6KNBw6YWewzl9z+sHImEWv+vz7XmT95f/+3/+7wP814v+efDOV3/SoX3lHAA+6ODeUFfMfjOWMADgdk+eEKz0pF7aQdMAcOKLLjrcVMVX3xdWN29/GhYP7SvnP0cWfS8caSkfHZsPE9Fgnt02JNutQ0QYHB2dDz9/pKX8QjjuO9xUxd/66HdxTeCHZ3rojQObGQBcuNjfplkD3b19Y/6MrimSaKgSMmpGU5WevmE/swa6Oy73tQHA0Rdr2Mmv/6A1n9w9suQ7097Z9lM4FlTgTDrzZTu4StXVfpiI48rVcUDM5cmEksrFnHxfpTtU/3BFQzCQF/2bYVoNbH7zmItbSoMj40JSzmMyX5qDvriA7QdrIIpA+3cdsMpu0nXI8cV0MtKXCPZev+gCEM1S2NHPvWfP/hL+7FSr3+0p5RBEyhEN5JCKYr8XnASMT0xBNyzQGQeI8fjsGD39RMPk7se2bd5ZtTyoFYXftF6y37gx7NeUtJJOTFlAHDZLDuILU3j3+H5oOrD3yWbIztugaAzgnBKJuBLpGfQrS8wO4FZgV+c1IxaLgWVU0tMLEETCos4xMzEIv9cJXQcyagIwigDGwJgOAtHAwAhisQUjy0ORGERiELgG4iakkzo4MYAxcM5hAMi1WWG1yYCJIcMUaBkVRLdGeSU2995TLWzcUAzONJ7J6FBVBYIggMzmFbvdBV44Corg8vjhzC+EJEl8U1kJtgYrhCzgc/vvTwXKSib1paRFVRVORDAJAsw5FuTaJEhWM2SHB3mOAlhkNxwuLzeJsGwqWzf5TFNdKgtY5qHp6ZFf67Y/sAVadCaVY5YACDDb3Oi4NIjLnWMw2QthCBIsVhsUTU9tvXsjeq9+X1d75/KEs4LNOfcdf/+HthMnvwxOD0wmHaXr7ZItn2wuH2SnBzbZAbPJwpPx+VQuzcm7dgRCB57a1uBzUDRL4bfnI0RE0eaXd9W89mpjqHZnUI5Hh2l2dkZZUhOqpi2qSmpOmZ64Tuu9qlz/SEXo6MEHa3wOip46F1n7633eekV8ds8Wxjn37Wl63VVa+ej5oeEZ/82ZBETJjpJ1Rbij2D3Z/1trXUvLsblCK0XfOx0SX2kMsn9dX+d+7Kf6h8o4AIykuffjT8L20LU+w4AZd5VvEPY+XpWqLV327HR7DzXuDnD8r+ovkBehJ8i+y8YAAAAASUVORK5CYII=);
        }

        .notifyjs-bootstrap-warn {
            color: #C09853;
            background-color: #FCF8E3;
            border-color: #FBEED5;
            background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAMAAAC6V+0/AAABJlBMVEXr6eb/2oD/wi7/xjr/0mP/ykf/tQD/vBj/3o7/uQ//vyL/twebhgD/4pzX1K3z8e349vK6tHCilCWbiQymn0jGworr6dXQza3HxcKkn1vWvV/5uRfk4dXZ1bD18+/52YebiAmyr5S9mhCzrWq5t6ufjRH54aLs0oS+qD751XqPhAybhwXsujG3sm+Zk0PTwG6Shg+PhhObhwOPgQL4zV2nlyrf27uLfgCPhRHu7OmLgAafkyiWkD3l49ibiAfTs0C+lgCniwD4sgDJxqOilzDWowWFfAH08uebig6qpFHBvH/aw26FfQTQzsvy8OyEfz20r3jAvaKbhgG9q0nc2LbZxXanoUu/u5WSggCtp1anpJKdmFz/zlX/1nGJiYmuq5Dx7+sAAADoPUZSAAAAAXRSTlMAQObYZgAAAAFiS0dEAIgFHUgAAAAJcEhZcwAACxMAAAsTAQCanBgAAAAHdElNRQfdBgUBGhh4aah5AAAAlklEQVQY02NgoBIIE8EUcwn1FkIXM1Tj5dDUQhPU502Mi7XXQxGz5uVIjGOJUUUW81HnYEyMi2HVcUOICQZzMMYmxrEyMylJwgUt5BljWRLjmJm4pI1hYp5SQLGYxDgmLnZOVxuooClIDKgXKMbN5ggV1ACLJcaBxNgcoiGCBiZwdWxOETBDrTyEFey0jYJ4eHjMGWgEAIpRFRCUt08qAAAAAElFTkSuQmCC);
        }
    </style>
    <style type="text/css" id="core-notify">
        .notifyjs-corner {
            position: fixed;
            margin: 5px;
            z-index: 1050;
        }

        .notifyjs-corner .notifyjs-wrapper,
        .notifyjs-corner .notifyjs-container {
            position: relative;
            display: block;
            height: inherit;
            width: inherit;
            margin: 3px;
        }

        .notifyjs-wrapper {
            z-index: 1;
            position: absolute;
            display: inline-block;
            height: 0;
            width: 0;
        }

        .notifyjs-container {
            display: none;
            z-index: 1;
            position: absolute;
        }

        .notifyjs-hidable {
            cursor: pointer;
        }

        [data-notify-text],
        [data-notify-html] {
            position: relative;
        }

        .notifyjs-arrow {
            position: absolute;
            z-index: 2;
            width: 0;
            height: 0;
        }
    </style>
</head>

<body class="" style="">
    <form id="logout-form" action="http://agris.test/logout" method="POST" style="display: none;">
        <input type="hidden" name="_token" value="TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI">
    </form>
    <nav class="navbar navbar-vertical fixed-left navbar-expand-md navbar-light bg-white" id="sidenav-main">

        <div class="container-fluid">
            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main"
                aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Brand -->
            <a class="navbar-brand pt-0" href="/">
                <img src="/default/agris_logo_dark.png" class="navbar-brand-img" alt="...">
            </a>
            <!-- User -->
            <ul class="nav align-items-center d-md-none">
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <div class="media align-items-center">
                            <span class="avatar avatar-sm rounded-circle">


                                <img alt="..." src="https://www.gravatar.com/avatar/4cb1f144288e5d61695b0d3f9c63835c">
                            </span>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                        <div class=" dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome!</h6>
                        </div>
                        <a href="http://agris.test/profile" class="dropdown-item">
                            <i class="ni ni-single-02"></i>
                            <span>My profile</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="http://agris.test/logout" class="dropdown-item"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="ni ni-user-run"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </li>
            </ul>
            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="sidenav-collapse-main">
                <!-- Collapse header -->
                <div class="navbar-collapse-header d-md-none">
                    <div class="row">
                        <div class="col-6 collapse-brand">
                            <a href="http://agris.test/home">
                                <img src="/default/agris_logo_dark.png">
                            </a>
                        </div>
                        <div class="col-6 collapse-close">
                            <button type="button" class="navbar-toggler" data-toggle="collapse"
                                data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
                                aria-label="Toggle sidenav">
                                <span></span>
                                <span></span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Navigation -->
                <hr class="my-3">
                <ul class="navbar-nav ">
                    <li class="nav-item">
                        <a class="nav-link active active-pro" href="http://agris.test/stopimpersonate">
                            <i class="ni ni-button-power text-red"></i>
                            <span class="nav-link-text">Back to your account</span>
                        </a>
                    </li>
                </ul>
                <hr class="my-3">
                <span></span>

                <span></span>

                <span></span>

                <ul class="navbar-nav">


                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/home">
                            <i class="ni ni-tv-2 text-primary"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/supplier/supplier">
                            <i class="ni ni-basket text-orangse"></i> Supplier
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/live-stock">
                            <i class="ni ni-settings text-success"></i> Livestock
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/client/client">
                            <i class="ni ni-basket text-orangse"></i> Client
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/live">
                            <i class="ni ni-basket text-success"></i> Live Orders<div class="blob red"></div>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/orders">
                            <i class="ni ni-basket text-orangse"></i> Orders
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/shops/1/edit">
                            <i class="ni ni-shop text-info"></i> Restaurant
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/items">
                            <i class="ni ni-collection text-pink"></i> Menu
                        </a>
                    </li>



                    <!-- Exrta menus -->
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/expenses/expenses">
                            <i class="ni ni-money-coins text-red"></i> Expenses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/fields/list">
                            <i class="ni ni-pin-3 text-blue"></i> Fields
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/fields/list?page=notes">
                            <i class="ni ni-ruler-pencil  text-green"></i> Notes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/staff/list">
                            <i class="ni ni-single-02 text-blue"></i> Staff
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/fields/list?page=weather">
                            <i class="ni ni-planet text-blue"></i> Weather
                        </a>
                    </li>



                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/simpledelivery">
                            <i class="ni ni-pin-3 text-blue"></i> Delivery areas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/plan">
                            <i class="ni ni-credit-card text-orange"></i> Plan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="http://agris.test/share/menu">
                            <i class="ni ni-send text-green"></i> Share
                        </a>
                    </li>


                </ul>

                <span></span>

                <span></span>


                <!-- Divider -->
                <hr class="my-3">
                <!-- Heading -->

            </div>
        </div>
    </nav>

    <div class="main-content">
        <!-- Top navbar -->
        <nav class="navbar navbar-top navbar-expand-md navbar-dark" id="navbar-main">
            <div class="container-fluid">

                <!-- Brand -->
                <a class="h4 mb-0 text-white text-uppercase d-none d-lg-inline-block"></a>

                <!-- Form -->
                <form method="GET"
                    class="navbar-search navbar-search-dark form-inline mr-3 d-none d-md-flex ml-lg-auto">

                </form>

                <!-- User -->
                <ul class="navbar-nav align-items-center d-none d-md-flex">


                    <!-- If user is owner or staff, show go to store-->

                    <a href="http://agris.test/shop/myfarm" target="_blank" class="nav-link" role="button">
                        <i class="ni ni-shop"></i>
                        <span class="nav-link-inner--text bold">Store</span>
                    </a>
                    <!-- End owner and staf -->




                    <li class="nav-item dropdown">
                        <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <div class="media align-items-center">
                                <span class="avatar avatar-sm rounded-circle">

                                    <img id="profile-image-nav" alt="..."
                                        src="https://www.gravatar.com/avatar/4cb1f144288e5d61695b0d3f9c63835c">
                                </span>
                                <div class="media-body ml-2 d-none d-lg-block">
                                    <span class="mb-0 text-sm  font-weight-bold">Demo Owner</span>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                            <div class=" dropdown-header noti-title">
                                <h6 class="text-overflow m-0">Welcome!</h6>
                            </div>
                            <a href="http://agris.test/profile" class="dropdown-item">
                                <i class="ni ni-single-02"></i>
                                <span>My profile</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="http://agris.test/logout" class="dropdown-item"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="ni ni-user-run"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </li>
                </ul>

            </div>

        </nav>

        <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
        </div>
        <div class="container-fluid mt--7">
            <div class="row">
                <div class="col">
                    <div class="card shadow">
                        <div class="card-header border-0">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h3 class="mb-0">Client management</h3>
                                </div>

                                <div class="col-4 text-right">
                                    <a href="{{ route('client.create') }}"
                                        class="btn btn-sm btn-primary">Add new Client</a>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                        </div>

                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($client as $cl)
                                    <tr>

                                        <td>{{$cl->name}}</td>

                                        <td>{{$cl->email}}</td>

                                        <td>{{$cl->phone}}</td>

                                        <td>{{$cl->address}}</td>

                                        <td>{{$cl->description}}</td>
                                        <td><img height="50px;" width="50px;" src="/Images/{{$cl->image}}"></td>

                                        <td>
                                            <a href="{{route('client.edit',$cl->id)}}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{route('client.destroy',$cl->id)}}"
                                                class="btn btn-danger btn-sm">Delete</a>
                                                <a href="{{route('client.show',$cl->id)}}"
                                                class="btn btn-primary btn-sm">Ledger</a>
                                        </td>
                                    </tr>
                                  @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer py-4">
                            <nav class="d-flex justify-content-end" aria-label="...">
                                <nav>
                                    <ul class="pagination">

                                        <li class="page-item disabled" aria-disabled="true"
                                            aria-label="pagination.previous">
                                            <span class="page-link" aria-hidden="true">‹</span>
                                        </li>





                                        <li class="page-item active" aria-current="page"><span
                                                class="page-link">1</span></li>
                                        <li class="page-item"><a class="page-link"
                                                href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                        <li class="page-item">
                                            <a class="page-link" href="http://agris.test/expenses/expenses?page=2"
                                                rel="next" aria-label="pagination.next">›</a>
                                        </li>
                                    </ul>
                                </nav>

                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="footer">
                <div class="row align-items-center justify-content-xl-between">
                </div>
            </footer>
        </div>
    </div>


    <!-- Commented because navtabs includes same script -->
    <script src="http://agris.test/argon/vendor/jquery/dist/jquery.min.js"></script>

    <script src="http://agris.test/argonfront/js/core/popper.min.js" type="text/javascript"></script>
    <script src="http://agris.test/argon/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        var t = "translationsen";
        window.translations = { "custom": { "customer_phone_number": "Customer phone number", "delivery_area_name": "Delivery area name", "client_phone": "Customer phone number", "client_name": "Client name" } };


    </script>

    <!-- Navtabs -->
    <script src="http://agris.test/argonfront/js/core/jquery.min.js" type="text/javascript"></script>


    <script src="http://agris.test/argon/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

    <!-- Nouslider -->
    <script src="http://agris.test/argon/vendor/nouislider/distribute/nouislider.min.js"
        type="text/javascript"></script>

    <!-- Latest compiled and minified JavaScript -->
    <script src="http://agris.test/vendor/jasny/js/jasny-bootstrap.min.js"></script>
    <!-- Custom js -->
    <script src="http://agris.test/custom/js/orders.js"></script>
    <!-- Custom js -->
    <script src="http://agris.test/custom/js/mresto.js"></script>
    <!-- AJAX -->

    <!-- SELECT2 -->
    <script src="http://agris.test/custom/js/select2.js"></script>
    <script src="http://agris.test/vendor/select2/select2.min.js"></script>

    <!-- DATE RANGE PICKER -->
    <script type="text/javascript" src="http://agris.test/vendor/moment/moment.min.js"></script>
    <script type="text/javascript" src="http://agris.test/vendor/daterangepicker/daterangepicker.min.js"></script>

    <!-- All in one -->
    <script src="http://agris.test/custom/js/js.js?id=3.5.0"></script>

    <!-- Argon JS -->
    <script src="http://agris.test/argon/js/argon.js?v=1.0.0"></script>

    <!-- Import Vue -->
    <script src="http://agris.test/vendor/vue/vue.js"></script>

    <!-- Import AXIOS --->
    <script src="http://agris.test/vendor/axios/axios.min.js"></script>

    <!-- Flatpickr datepicker -->
    <script src="http://agris.test/vendor/flatpickr/flatpickr.js"></script>

    <!-- Notify JS -->
    <script src="http://agris.test/custom/js/notify.min.js"></script>

    <!-- Cart custom sidemenu -->
    <script src="http://agris.test/custom/js/cartSideMenu.js"></script>


    <script>
        var ONESIGNAL_APP_ID = "";
        var USER_ID = '2';
        var PUSHER_APP_KEY = "";
        var PUSHER_APP_CLUSTER = "eu";
    </script>


    <!-- OneSignal -->


    <script src="http://agris.test/custom/js/rmap.js"></script>

    <!-- Pusher -->

    <!-- Custom JS defined by admin -->
    <script type="text/javascript">
        var phpdebugbar = new PhpDebugBar.DebugBar();
        phpdebugbar.addIndicator("php_version", new PhpDebugBar.DebugBar.Indicator({ "icon": "code", "tooltip": "PHP Version" }), "right");
        phpdebugbar.addTab("messages", new PhpDebugBar.DebugBar.Tab({ "icon": "list-alt", "title": "Messages", "widget": new PhpDebugBar.Widgets.MessagesWidget() }));
        phpdebugbar.addIndicator("time", new PhpDebugBar.DebugBar.Indicator({ "icon": "clock-o", "tooltip": "Request Duration" }), "right");
        phpdebugbar.addTab("timeline", new PhpDebugBar.DebugBar.Tab({ "icon": "tasks", "title": "Timeline", "widget": new PhpDebugBar.Widgets.TimelineWidget() }));
        phpdebugbar.addIndicator("memory", new PhpDebugBar.DebugBar.Indicator({ "icon": "cogs", "tooltip": "Memory Usage" }), "right");
        phpdebugbar.addTab("exceptions", new PhpDebugBar.DebugBar.Tab({ "icon": "bug", "title": "Exceptions", "widget": new PhpDebugBar.Widgets.ExceptionsWidget() }));
        phpdebugbar.addTab("views", new PhpDebugBar.DebugBar.Tab({ "icon": "leaf", "title": "Views", "widget": new PhpDebugBar.Widgets.TemplatesWidget() }));
        phpdebugbar.addTab("route", new PhpDebugBar.DebugBar.Tab({ "icon": "share", "title": "Route", "widget": new PhpDebugBar.Widgets.HtmlVariableListWidget() }));
        phpdebugbar.addIndicator("currentroute", new PhpDebugBar.DebugBar.Indicator({ "icon": "share", "tooltip": "Route" }), "right");
        phpdebugbar.addTab("queries", new PhpDebugBar.DebugBar.Tab({ "icon": "database", "title": "Queries", "widget": new PhpDebugBar.Widgets.LaravelSQLQueriesWidget() }));
        phpdebugbar.addTab("models", new PhpDebugBar.DebugBar.Tab({ "icon": "cubes", "title": "Models", "widget": new PhpDebugBar.Widgets.HtmlVariableListWidget() }));
        phpdebugbar.addTab("emails", new PhpDebugBar.DebugBar.Tab({ "icon": "inbox", "title": "Mails", "widget": new PhpDebugBar.Widgets.MailsWidget() }));
        phpdebugbar.addTab("gate", new PhpDebugBar.DebugBar.Tab({ "icon": "list-alt", "title": "Gate", "widget": new PhpDebugBar.Widgets.MessagesWidget() }));
        phpdebugbar.addTab("session", new PhpDebugBar.DebugBar.Tab({ "icon": "archive", "title": "Session", "widget": new PhpDebugBar.Widgets.VariableListWidget() }));
        phpdebugbar.addTab("request", new PhpDebugBar.DebugBar.Tab({ "icon": "tags", "title": "Request", "widget": new PhpDebugBar.Widgets.HtmlVariableListWidget() }));
        phpdebugbar.setDataMap({
            "php_version": ["php.version",],
            "messages": ["messages.messages", []],
            "messages:badge": ["messages.count", null],
            "time": ["time.duration_str", '0ms'],
            "timeline": ["time", {}],
            "memory": ["memory.peak_usage_str", '0B'],
            "exceptions": ["exceptions.exceptions", []],
            "exceptions:badge": ["exceptions.count", null],
            "views": ["views", []],
            "views:badge": ["views.nb_templates", 0],
            "route": ["route", {}],
            "currentroute": ["route.uri",],
            "queries": ["queries", []],
            "queries:badge": ["queries.nb_statements", 0],
            "models": ["models.data", {}],
            "models:badge": ["models.count", 0],
            "emails": ["swiftmailer_mails.mails", []],
            "emails:badge": ["swiftmailer_mails.count", null],
            "gate": ["gate.messages", []],
            "gate:badge": ["gate.count", null],
            "session": ["session", {}],
            "request": ["request", {}]
        });
        phpdebugbar.restoreState();
        phpdebugbar.ajaxHandler = new PhpDebugBar.AjaxHandler(phpdebugbar, undefined, true);
        phpdebugbar.ajaxHandler.bindToFetch();
        phpdebugbar.ajaxHandler.bindToXHR();
        phpdebugbar.setOpenHandler(new PhpDebugBar.OpenHandler({ "url": "http:\/\/agris.test\/_debugbar\/open" }));
        phpdebugbar.addDataSet({ "__meta": { "id": "X725a189bc3504bb2819fbe2ed01fc72a", "datetime": "2023-12-21 11:47:18", "utime": 1703155638.554304, "method": "GET", "uri": "\/expenses\/expenses", "ip": "127.0.0.1" }, "php": { "version": "8.1.10", "interface": "apache2handler" }, "messages": { "count": 0, "messages": [] }, "time": { "start": 1703155633.524679, "end": 1703155638.554323, "duration": 5.029644012451172, "duration_str": "5.03s", "measures": [{ "label": "Booting", "start": 1703155633.524679, "relative_start": 0, "end": 1703155634.573578, "relative_end": 1703155634.573578, "duration": 1.0488989353179932, "duration_str": "1.05s", "params": [], "collector": null }, { "label": "Application", "start": 1703155634.59888, "relative_start": 1.0742011070251465, "end": 1703155638.554325, "relative_end": 2.1457672119140625e-6, "duration": 3.9554450511932373, "duration_str": "3.96s", "params": [], "collector": null }] }, "memory": { "peak_usage": 29469960, "peak_usage_str": "28MB" }, "exceptions": { "count": 0, "exceptions": [] }, "views": { "nb_templates": 24, "templates": [{ "name": "expenses::expenses.index (\\modules\\Expenses\\Resources\\views\\expenses\\index.blade.php)", "param_count": 1, "params": ["setup"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.tableactions (\\resources\\views\\partials\\tableactions.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "general.index (\\resources\\views\\general\\index.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "partials.flash (\\resources\\views\\partials\\flash.blade.php)", "param_count": 19, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name"], "type": "blade" }, { "name": "pagination::bootstrap-4 (\\resources\\views\\vendor\\pagination\\bootstrap-4.blade.php)", "param_count": 2, "params": ["paginator", "elements"], "type": "blade" }, { "name": "layouts.footers.auth (\\resources\\views\\layouts\\footers\\auth.blade.php)", "param_count": 20, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field"], "type": "blade" }, { "name": "layouts.footers.nav (\\resources\\views\\layouts\\footers\\nav.blade.php)", "param_count": 20, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field"], "type": "blade" }, { "name": "layouts.app (\\resources\\views\\layouts\\app.blade.php)", "param_count": 20, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field"], "type": "blade" }, { "name": "laravelpwa::meta (\\resources\\views\\vendor\\laravelpwa\\meta.blade.php)", "param_count": 1, "params": ["config"], "type": "blade" }, { "name": "layouts.rtl (\\resources\\views\\layouts\\rtl.blade.php)", "param_count": 21, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field", "config"], "type": "blade" }, { "name": "layouts.common (\\resources\\views\\layouts\\common.blade.php)", "param_count": 21, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field", "config"], "type": "blade" }, { "name": "layouts.navbars.sidebar (\\resources\\views\\layouts\\navbars\\sidebar.blade.php)", "param_count": 21, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field", "config"], "type": "blade" }, { "name": "layouts.navbars.menus.owner (\\resources\\views\\layouts\\navbars\\menus\\owner.blade.php)", "param_count": 21, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field", "config"], "type": "blade" }, { "name": "layouts.navbars.navbar (\\resources\\views\\layouts\\navbars\\navbar.blade.php)", "param_count": 21, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field", "config"], "type": "blade" }, { "name": "layouts.navbars.navs.auth (\\resources\\views\\layouts\\navbars\\navs\\auth.blade.php)", "param_count": 21, "params": ["__env", "app", "errors", "setup", "__currentLoopData", "item", "loop", "title", "action_link", "action_name", "action_link2", "action_name2", "action_link3", "action_name3", "items", "item_names", "webroute_path", "fields", "parameter_name", "field", "config"], "type": "blade" }] }, "route": { "uri": "GET expenses\/expenses", "middleware": "web, impersonate", "controller": "Modules\\Expenses\\Http\\Controllers\\ExpensesController@index", "as": "expenses.expenses.index", "namespace": "Modules\\Expenses\\Http\\Controllers", "prefix": "expenses\/expenses", "where": [], "file": "<a href=\"phpstorm:\/\/open?file=C:\\laragon\\www\\Agris\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php&line=81\">\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php:81-105<\/a>" }, "queries": { "nb_statements": 35, "nb_failed_statements": 0, "accumulated_duration": 0.3519499999999999, "accumulated_duration_str": "352ms", "statements": [{ "sql": "select * from `users` where `id` = 2 and `users`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 15, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Auth\\EloquentUserProvider.php", "line": 53 }, { "index": 16, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Auth\\SessionGuard.php", "line": 262 }, { "index": 17, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Auth\\AuthManager.php", "line": 340 }, { "index": 19, "namespace": "middleware", "name": "impersonate", "line": 22 }, { "index": 20, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php", "line": 167 }], "duration": 0.0008900000000000001, "duration_str": "890\u03bcs", "stmt_id": "\\vendor\\laravel\\framework\\src\\Illuminate\\Auth\\EloquentUserProvider.php:53", "connection": "alright_agris" }, { "sql": "select column_name as `column_name` from information_schema.columns where table_schema = 'alright_agris' and table_name = 'roles'", "type": "query", "params": [], "bindings": ["alright_agris", "roles"], "hints": null, "show_copy": false, "backtrace": [{ "index": 14, "namespace": null, "name": "\\vendor\\spatie\\laravel-permission\\src\\Models\\Role.php", "line": 26 }, { "index": 17, "namespace": null, "name": "\\vendor\\spatie\\laravel-permission\\src\\Traits\\HasRoles.php", "line": 47 }, { "index": 22, "namespace": null, "name": "\\vendor\\spatie\\laravel-permission\\src\\Traits\\HasRoles.php", "line": 185 }, { "index": 23, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 55 }, { "index": 24, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 83 }], "duration": 0.2526, "duration_str": "253ms", "stmt_id": "\\vendor\\spatie\\laravel-permission\\src\\Models\\Role.php:26", "connection": "alright_agris" }, { "sql": "select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` = 2 and `model_has_roles`.`model_type` = 'App\\User'", "type": "query", "params": [], "bindings": ["2", "App\\User"], "hints": null, "show_copy": false, "backtrace": [{ "index": 19, "namespace": null, "name": "\\vendor\\spatie\\laravel-permission\\src\\Traits\\HasRoles.php", "line": 185 }, { "index": 20, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 55 }, { "index": 21, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 83 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Controller.php", "line": 54 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\ControllerDispatcher.php", "line": 45 }], "duration": 0.0015300000000000001, "duration_str": "1.53ms", "stmt_id": "\\vendor\\spatie\\laravel-permission\\src\\Traits\\HasRoles.php:185", "connection": "alright_agris" }, { "sql": "select `name`, `id` from `expenses_category` where `expenses_category`.`deleted_at` is null", "type": "query", "params": [], "bindings": [], "hints": null, "show_copy": false, "backtrace": [{ "index": 16, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 71 }, { "index": 17, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 84 }, { "index": 18, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Controller.php", "line": 54 }, { "index": 19, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\ControllerDispatcher.php", "line": 45 }, { "index": 20, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Route.php", "line": 262 }], "duration": 0.033549999999999996, "duration_str": "33.55ms", "stmt_id": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php:71", "connection": "alright_agris" }, { "sql": "select `name`, `id` from `expenses_vendor` where `expenses_vendor`.`deleted_at` is null", "type": "query", "params": [], "bindings": [], "hints": null, "show_copy": false, "backtrace": [{ "index": 16, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 72 }, { "index": 17, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 84 }, { "index": 18, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Controller.php", "line": 54 }, { "index": 19, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\ControllerDispatcher.php", "line": 45 }, { "index": 20, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Route.php", "line": 262 }], "duration": 0.0008, "duration_str": "800\u03bcs", "stmt_id": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php:72", "connection": "alright_agris" }, { "sql": "select count(*) as aggregate from `expenses` where `expenses`.`deleted_at` is null", "type": "query", "params": [], "bindings": [], "hints": null, "show_copy": false, "backtrace": [{ "index": 18, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 99 }, { "index": 19, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Controller.php", "line": 54 }, { "index": 20, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\ControllerDispatcher.php", "line": 45 }, { "index": 21, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Route.php", "line": 262 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Route.php", "line": 205 }], "duration": 0.00083, "duration_str": "830\u03bcs", "stmt_id": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php:99", "connection": "alright_agris" }, { "sql": "select * from `expenses` where `expenses`.`deleted_at` is null limit 10 offset 0", "type": "query", "params": [], "bindings": [], "hints": null, "show_copy": false, "backtrace": [{ "index": 18, "namespace": null, "name": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php", "line": 99 }, { "index": 19, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Controller.php", "line": 54 }, { "index": 20, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\ControllerDispatcher.php", "line": 45 }, { "index": 21, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Route.php", "line": 262 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Route.php", "line": 205 }], "duration": 0.0007099999999999999, "duration_str": "710\u03bcs", "stmt_id": "\\modules\\Expenses\\Http\\Controllers\\ExpensesController.php:99", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 1 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00067, "duration_str": "670\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 2 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0008399999999999999, "duration_str": "840\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 2 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0007, "duration_str": "700\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 3 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["3"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0006, "duration_str": "600\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 1 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00062, "duration_str": "620\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 1 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0007199999999999999, "duration_str": "720\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 1 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00064, "duration_str": "640\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 1 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0006, "duration_str": "600\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 1 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00177, "duration_str": "1.77ms", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 3 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["3"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0007099999999999999, "duration_str": "710\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 2 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00063, "duration_str": "630\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 1 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0006, "duration_str": "600\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 2 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0019399999999999999, "duration_str": "1.94ms", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 3 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["3"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0007199999999999999, "duration_str": "720\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 2 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00066, "duration_str": "660\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 3 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["3"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00078, "duration_str": "780\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 1 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0007099999999999999, "duration_str": "710\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 3 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["3"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00064, "duration_str": "640\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `expenses_category` where `expenses_category`.`id` = 1 and `expenses_category`.`id` is not null and `expenses_category`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 13 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00189, "duration_str": "1.89ms", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:13", "connection": "alright_agris" }, { "sql": "select * from `expenses_vendor` where `expenses_vendor`.`id` = 2 and `expenses_vendor`.`id` is not null and `expenses_vendor`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "d968254842230afdd94bbc352163cd4608dd3504", "line": 15 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00068, "duration_str": "680\u03bcs", "stmt_id": "view::d968254842230afdd94bbc352163cd4608dd3504:15", "connection": "alright_agris" }, { "sql": "select * from `companies` where `companies`.`user_id` = 2 and `companies`.`user_id` is not null and `companies`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": "view", "name": "824a51dd65dcf038041349f72777f75c4e05ce8c", "line": 54 }, { "index": 22, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 25, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.0010500000000000002, "duration_str": "1.05ms", "stmt_id": "view::824a51dd65dcf038041349f72777f75c4e05ce8c:54", "connection": "alright_agris" }, { "sql": "select * from `users` where `users`.`id` = 2 and `users`.`deleted_at` is null limit 1", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 20, "namespace": null, "name": "\\app\\Restorant.php", "line": 57 }, { "index": 21, "namespace": null, "name": "\\app\\User.php", "line": 116 }, { "index": 22, "namespace": "view", "name": "824a51dd65dcf038041349f72777f75c4e05ce8c", "line": 103 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 25, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }], "duration": 0.0008900000000000001, "duration_str": "890\u03bcs", "stmt_id": "\\app\\Restorant.php:57", "connection": "alright_agris" }, { "sql": "select * from `plan` where `plan`.`id` = 3 limit 1", "type": "query", "params": [], "bindings": ["3"], "hints": null, "show_copy": false, "backtrace": [{ "index": 16, "namespace": null, "name": "\\app\\Restorant.php", "line": 57 }, { "index": 17, "namespace": null, "name": "\\app\\User.php", "line": 116 }, { "index": 18, "namespace": "view", "name": "824a51dd65dcf038041349f72777f75c4e05ce8c", "line": 103 }, { "index": 20, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 21, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }], "duration": 0.01331, "duration_str": "13.31ms", "stmt_id": "\\app\\Restorant.php:57", "connection": "alright_agris" }, { "sql": "select * from `categories` where `categories`.`restorant_id` = 1 and `categories`.`restorant_id` is not null and (`categories`.`active` = 1) and `categories`.`deleted_at` is null order by `order_index` asc", "type": "query", "params": [], "bindings": ["1", "1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 19, "namespace": null, "name": "\\app\\Restorant.php", "line": 72 }, { "index": 20, "namespace": null, "name": "\\app\\User.php", "line": 116 }, { "index": 21, "namespace": "view", "name": "824a51dd65dcf038041349f72777f75c4e05ce8c", "line": 103 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }], "duration": 0.00099, "duration_str": "990\u03bcs", "stmt_id": "\\app\\Restorant.php:72", "connection": "alright_agris" }, { "sql": "select count(*) as aggregate from `items` where `category_id` in (1, 2, 3) and `deleted_at` is null and `items`.`deleted_at` is null", "type": "query", "params": [], "bindings": ["1", "2", "3"], "hints": null, "show_copy": false, "backtrace": [{ "index": 15, "namespace": null, "name": "\\app\\Restorant.php", "line": 72 }, { "index": 16, "namespace": null, "name": "\\app\\User.php", "line": 116 }, { "index": 17, "namespace": "view", "name": "824a51dd65dcf038041349f72777f75c4e05ce8c", "line": 103 }, { "index": 19, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 20, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }], "duration": 0.0008900000000000001, "duration_str": "890\u03bcs", "stmt_id": "\\app\\Restorant.php:72", "connection": "alright_agris" }, { "sql": "select * from `orders` where `orders`.`restorant_id` = 1 and `orders`.`restorant_id` is not null and `orders`.`deleted_at` is null", "type": "query", "params": [], "bindings": ["1"], "hints": null, "show_copy": false, "backtrace": [{ "index": 19, "namespace": null, "name": "\\app\\Restorant.php", "line": 103 }, { "index": 20, "namespace": null, "name": "\\app\\User.php", "line": 116 }, { "index": 21, "namespace": "view", "name": "824a51dd65dcf038041349f72777f75c4e05ce8c", "line": 103 }, { "index": 23, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 24, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }], "duration": 0.02512, "duration_str": "25.12ms", "stmt_id": "\\app\\Restorant.php:103", "connection": "alright_agris" }, { "sql": "select * from `configs` where `key` = 'plugins' and `model_type` = 'App\\Plans' and `model_id` is null limit 1", "type": "query", "params": [], "bindings": ["plugins", "App\\Plans"], "hints": null, "show_copy": false, "backtrace": [{ "index": 15, "namespace": null, "name": "\\app\\Traits\\HasConfig.php", "line": 12 }, { "index": 16, "namespace": null, "name": "\\app\\Traits\\HasConfig.php", "line": 17 }, { "index": 17, "namespace": null, "name": "\\app\\Restorant.php", "line": 145 }, { "index": 18, "namespace": null, "name": "\\app\\User.php", "line": 116 }, { "index": 19, "namespace": "view", "name": "824a51dd65dcf038041349f72777f75c4e05ce8c", "line": 103 }], "duration": 0.0008100000000000001, "duration_str": "810\u03bcs", "stmt_id": "\\app\\Traits\\HasConfig.php:12", "connection": "alright_agris" }, { "sql": "select * from `companies` where `companies`.`user_id` = 2 and `companies`.`user_id` is not null and `companies`.`deleted_at` is null", "type": "query", "params": [], "bindings": ["2"], "hints": null, "show_copy": false, "backtrace": [{ "index": 15, "namespace": "view", "name": "e65a91c1946bcb4d830637dfa62a7761271c7c42", "line": 20 }, { "index": 17, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\Filesystem\\Filesystem.php", "line": 108 }, { "index": 18, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\PhpEngine.php", "line": 58 }, { "index": 19, "namespace": null, "name": "\\vendor\\laravel\\framework\\src\\Illuminate\\View\\Engines\\CompilerEngine.php", "line": 61 }, { "index": 20, "namespace": null, "name": "\\vendor\\facade\\ignition\\src\\Views\\Engines\\CompilerEngine.php", "line": 37 }], "duration": 0.00086, "duration_str": "860\u03bcs", "stmt_id": "view::e65a91c1946bcb4d830637dfa62a7761271c7c42:20", "connection": "alright_agris" }] }, "models": { "data": { "App\\Order": 201, "App\\Categories": 3, "App\\Restorant": 4, "Modules\\Expenses\\Models\\Vendors": 10, "Modules\\Expenses\\Models\\Categories": 10, "Modules\\Expenses\\Models\\Expenses": 10, "Spatie\\Permission\\Models\\Role": 1, "App\\User": 2 }, "count": 241 }, "swiftmailer_mails": { "count": 0, "mails": [] }, "gate": { "count": 0, "messages": [] }, "session": { "_token": "TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI", "applocale_change": "en", "_previous": "array:1 [\n  \"url\" => \"http:\/\/agris.test\/expenses\/expenses\"\n]", "_flash": "array:2 [\n  \"old\" => []\n  \"new\" => []\n]", "login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d": "1", "auth": "array:1 [\n  \"password_confirmed_at\" => 1703139827\n]", "impersonate": "2", "PHPDEBUGBAR_STACK_DATA": "[]" }, "request": { "path_info": "\/expenses\/expenses", "status_code": "<pre class=sf-dump id=sf-dump-1017168178 data-indent-pad=\"  \"><span class=sf-dump-num>200<\/span>\n<\/pre><script>Sfdump(\"sf-dump-1017168178\", {\"maxDepth\":0})<\/script>\n", "status_text": "OK", "format": "html", "content_type": "text\/html; charset=UTF-8", "request_query": "<pre class=sf-dump id=sf-dump-1115408659 data-indent-pad=\"  \">[]\n<\/pre><script>Sfdump(\"sf-dump-1115408659\", {\"maxDepth\":0})<\/script>\n", "request_request": "<pre class=sf-dump id=sf-dump-357274707 data-indent-pad=\"  \">[]\n<\/pre><script>Sfdump(\"sf-dump-357274707\", {\"maxDepth\":0})<\/script>\n", "request_headers": "<pre class=sf-dump id=sf-dump-387702016 data-indent-pad=\"  \"><span class=sf-dump-note>array:9<\/span> [<samp data-depth=1 class=sf-dump-expanded>\n  \"<span class=sf-dump-key>host<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"10 characters\">agris.test<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>connection<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"10 characters\">keep-alive<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>upgrade-insecure-requests<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str>1<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>user-agent<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"111 characters\">Mozilla\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\/537.36 (KHTML, like Gecko) Chrome\/120.0.0.0 Safari\/537.36<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>accept<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"135 characters\">text\/html,application\/xhtml+xml,application\/xml;q=0.9,image\/avif,image\/webp,image\/apng,*\/*;q=0.8,application\/signed-exchange;v=b3;q=0.7<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>referer<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"28 characters\">http:\/\/agris.test\/live-stock<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>accept-encoding<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"13 characters\">gzip, deflate<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>accept-language<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"14 characters\">en-US,en;q=0.9<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>cookie<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"983 characters\">lang=eyJpdiI6ImtXQU9ORWkvbE15bTdMblAwbjlxb3c9PSIsInZhbHVlIjoieGV0L1gzWFRGQXF6Nk44ZThhVkFEaDE3bHlMMnFGeDJoTnZuOFE2U0x1dDYrT1NwVUlmMzNNRFpTRzFteTNmQiIsIm1hYyI6Ijg2ZTUwYWUyNWMwMzMxNjYwMDE2MTcwMDg0ZDE3MDUyNTJkYjIzMTI0YWQwNmQzNTJiYzNkYjYyOTFiYjMzNjciLCJ0YWciOiIifQ%3D%3D; XSRF-TOKEN=eyJpdiI6IkZMVnRqeVB4NXhPblp0OHd2OEtNdnc9PSIsInZhbHVlIjoiNldKK0FTOXAraWpXckJOeUxFZENYVCs4bW94VHQ0VEQyTkxuODVya2F5WUZhZEl5elBnWk5ITy9xZld2YkFyS1hseHlBdVlSZFJsMnFaSUdwUE9rWVl1SDAzYkhZQUtvdHQrV3FEUjV6Q1hVeklPdkJZM3lzbkhtRmhQNktuWk0iLCJtYWMiOiI0ZTI1N2EyZGE3MTE5OTM3MmEwZjVhZTZkZjQ4YWZiZjg2NjY4MDE2YmJkYWMxZTZiZGNlZTI1NTYwM2E1MjkyIiwidGFnIjoiIn0%3D; agriscloud_session=eyJpdiI6InhYRWxhZXVCdWovOFo2N2lhR3R1Q0E9PSIsInZhbHVlIjoiY2dQckJEUld1WEJxbmJuV1FvcDJReXVGbGJxWExVTkxqaXJ3NEtEWjFZZEVUaU1BMGcwRnFQeGd2UHJxNDBSRm55RzVEUjVqOExLSUtVK1NMSithVW9RV2hjNEhIUGpidlczZFFIUTlGN2d2U2hYWEo2OEFrZHZLUVNSTnNnaUkiLCJtYWMiOiJiMGVhZDlmODA4ZGQwNGI4MTdkNDAyYmM5ZjJmMDVkYzNkNDEwNTFlMDgxOTVjNWM0NTc0ZjJiNThlMzQ5ZjhlIiwidGFnIjoiIn0%3D<\/span>\"\n  <\/samp>]\n<\/samp>]\n<\/pre><script>Sfdump(\"sf-dump-387702016\", {\"maxDepth\":0})<\/script>\n", "request_server": "<pre class=sf-dump id=sf-dump-923639649 data-indent-pad=\"  \"><span class=sf-dump-note>array:38<\/span> [<samp data-depth=1 class=sf-dump-expanded>\n  \"<span class=sf-dump-key>REDIRECT_STATUS<\/span>\" => \"<span class=sf-dump-str title=\"3 characters\">200<\/span>\"\n  \"<span class=sf-dump-key>HTTP_HOST<\/span>\" => \"<span class=sf-dump-str title=\"10 characters\">agris.test<\/span>\"\n  \"<span class=sf-dump-key>HTTP_CONNECTION<\/span>\" => \"<span class=sf-dump-str title=\"10 characters\">keep-alive<\/span>\"\n  \"<span class=sf-dump-key>HTTP_UPGRADE_INSECURE_REQUESTS<\/span>\" => \"<span class=sf-dump-str>1<\/span>\"\n  \"<span class=sf-dump-key>HTTP_USER_AGENT<\/span>\" => \"<span class=sf-dump-str title=\"111 characters\">Mozilla\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\/537.36 (KHTML, like Gecko) Chrome\/120.0.0.0 Safari\/537.36<\/span>\"\n  \"<span class=sf-dump-key>HTTP_ACCEPT<\/span>\" => \"<span class=sf-dump-str title=\"135 characters\">text\/html,application\/xhtml+xml,application\/xml;q=0.9,image\/avif,image\/webp,image\/apng,*\/*;q=0.8,application\/signed-exchange;v=b3;q=0.7<\/span>\"\n  \"<span class=sf-dump-key>HTTP_REFERER<\/span>\" => \"<span class=sf-dump-str title=\"28 characters\">http:\/\/agris.test\/live-stock<\/span>\"\n  \"<span class=sf-dump-key>HTTP_ACCEPT_ENCODING<\/span>\" => \"<span class=sf-dump-str title=\"13 characters\">gzip, deflate<\/span>\"\n  \"<span class=sf-dump-key>HTTP_ACCEPT_LANGUAGE<\/span>\" => \"<span class=sf-dump-str title=\"14 characters\">en-US,en;q=0.9<\/span>\"\n  \"<span class=sf-dump-key>HTTP_COOKIE<\/span>\" => \"<span class=sf-dump-str title=\"983 characters\">lang=eyJpdiI6ImtXQU9ORWkvbE15bTdMblAwbjlxb3c9PSIsInZhbHVlIjoieGV0L1gzWFRGQXF6Nk44ZThhVkFEaDE3bHlMMnFGeDJoTnZuOFE2U0x1dDYrT1NwVUlmMzNNRFpTRzFteTNmQiIsIm1hYyI6Ijg2ZTUwYWUyNWMwMzMxNjYwMDE2MTcwMDg0ZDE3MDUyNTJkYjIzMTI0YWQwNmQzNTJiYzNkYjYyOTFiYjMzNjciLCJ0YWciOiIifQ%3D%3D; XSRF-TOKEN=eyJpdiI6IkZMVnRqeVB4NXhPblp0OHd2OEtNdnc9PSIsInZhbHVlIjoiNldKK0FTOXAraWpXckJOeUxFZENYVCs4bW94VHQ0VEQyTkxuODVya2F5WUZhZEl5elBnWk5ITy9xZld2YkFyS1hseHlBdVlSZFJsMnFaSUdwUE9rWVl1SDAzYkhZQUtvdHQrV3FEUjV6Q1hVeklPdkJZM3lzbkhtRmhQNktuWk0iLCJtYWMiOiI0ZTI1N2EyZGE3MTE5OTM3MmEwZjVhZTZkZjQ4YWZiZjg2NjY4MDE2YmJkYWMxZTZiZGNlZTI1NTYwM2E1MjkyIiwidGFnIjoiIn0%3D; agriscloud_session=eyJpdiI6InhYRWxhZXVCdWovOFo2N2lhR3R1Q0E9PSIsInZhbHVlIjoiY2dQckJEUld1WEJxbmJuV1FvcDJReXVGbGJxWExVTkxqaXJ3NEtEWjFZZEVUaU1BMGcwRnFQeGd2UHJxNDBSRm55RzVEUjVqOExLSUtVK1NMSithVW9RV2hjNEhIUGpidlczZFFIUTlGN2d2U2hYWEo2OEFrZHZLUVNSTnNnaUkiLCJtYWMiOiJiMGVhZDlmODA4ZGQwNGI4MTdkNDAyYmM5ZjJmMDVkYzNkNDEwNTFlMDgxOTVjNWM0NTc0ZjJiNThlMzQ5ZjhlIiwidGFnIjoiIn0%3D<\/span>\"\n  \"<span class=sf-dump-key>PATH<\/span>\" => \"<span class=sf-dump-str title=\"555 characters\">C:\\WINDOWS\\system32;C:\\WINDOWS;C:\\WINDOWS\\System32\\Wbem;C:\\WINDOWS\\System32\\WindowsPowerShell\\v1.0\\;C:\\WINDOWS\\System32\\OpenSSH\\;C:\\flutter;C:\\Program Files\\Git\\cmd;C:\\xampp\\php;F:\\xampp\\php;C:\\ProgramData\\ComposerSetup\\bin;C:\\Program Files\\nodejs\\;C:\\Users\\absar\\.dnx\\bin;C:\\Users\\absar\\AppData\\Local\\Microsoft\\WindowsApps;C:\\flutter\\bin;C:\\Users\\absar\\AppData\\Local\\Microsoft\\WindowsApps;C:\\scr\\flutter\\bin;;C:\\Users\\absar\\AppData\\Local\\Programs\\Microsoft VS Code\\bin;C:\\Users\\absar\\AppData\\Roaming\\Composer\\vendor\\bin;C:\\Users\\absar\\AppData\\Roaming\\npm<\/span>\"\n  \"<span class=sf-dump-key>SystemRoot<\/span>\" => \"<span class=sf-dump-str title=\"10 characters\">C:\\WINDOWS<\/span>\"\n  \"<span class=sf-dump-key>COMSPEC<\/span>\" => \"<span class=sf-dump-str title=\"27 characters\">C:\\WINDOWS\\system32\\cmd.exe<\/span>\"\n  \"<span class=sf-dump-key>PATHEXT<\/span>\" => \"<span class=sf-dump-str title=\"53 characters\">.COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC<\/span>\"\n  \"<span class=sf-dump-key>WINDIR<\/span>\" => \"<span class=sf-dump-str title=\"10 characters\">C:\\WINDOWS<\/span>\"\n  \"<span class=sf-dump-key>SERVER_SIGNATURE<\/span>\" => \"\"\n  \"<span class=sf-dump-key>SERVER_SOFTWARE<\/span>\" => \"<span class=sf-dump-str title=\"47 characters\">Apache\/2.4.54 (Win64) OpenSSL\/1.1.1q PHP\/8.1.10<\/span>\"\n  \"<span class=sf-dump-key>SERVER_NAME<\/span>\" => \"<span class=sf-dump-str title=\"10 characters\">agris.test<\/span>\"\n  \"<span class=sf-dump-key>SERVER_ADDR<\/span>\" => \"<span class=sf-dump-str title=\"9 characters\">127.0.0.1<\/span>\"\n  \"<span class=sf-dump-key>SERVER_PORT<\/span>\" => \"<span class=sf-dump-str title=\"2 characters\">80<\/span>\"\n  \"<span class=sf-dump-key>REMOTE_ADDR<\/span>\" => \"<span class=sf-dump-str title=\"9 characters\">127.0.0.1<\/span>\"\n  \"<span class=sf-dump-key>DOCUMENT_ROOT<\/span>\" => \"<span class=sf-dump-str title=\"27 characters\">C:\/laragon\/www\/Agris\/public<\/span>\"\n  \"<span class=sf-dump-key>REQUEST_SCHEME<\/span>\" => \"<span class=sf-dump-str title=\"4 characters\">http<\/span>\"\n  \"<span class=sf-dump-key>CONTEXT_PREFIX<\/span>\" => \"\"\n  \"<span class=sf-dump-key>CONTEXT_DOCUMENT_ROOT<\/span>\" => \"<span class=sf-dump-str title=\"27 characters\">C:\/laragon\/www\/Agris\/public<\/span>\"\n  \"<span class=sf-dump-key>SERVER_ADMIN<\/span>\" => \"<span class=sf-dump-str title=\"17 characters\">admin@example.com<\/span>\"\n  \"<span class=sf-dump-key>SCRIPT_FILENAME<\/span>\" => \"<span class=sf-dump-str title=\"37 characters\">C:\/laragon\/www\/Agris\/public\/index.php<\/span>\"\n  \"<span class=sf-dump-key>REMOTE_PORT<\/span>\" => \"<span class=sf-dump-str title=\"5 characters\">59488<\/span>\"\n  \"<span class=sf-dump-key>REDIRECT_URL<\/span>\" => \"<span class=sf-dump-str title=\"18 characters\">\/expenses\/expenses<\/span>\"\n  \"<span class=sf-dump-key>GATEWAY_INTERFACE<\/span>\" => \"<span class=sf-dump-str title=\"7 characters\">CGI\/1.1<\/span>\"\n  \"<span class=sf-dump-key>SERVER_PROTOCOL<\/span>\" => \"<span class=sf-dump-str title=\"8 characters\">HTTP\/1.1<\/span>\"\n  \"<span class=sf-dump-key>REQUEST_METHOD<\/span>\" => \"<span class=sf-dump-str title=\"3 characters\">GET<\/span>\"\n  \"<span class=sf-dump-key>QUERY_STRING<\/span>\" => \"\"\n  \"<span class=sf-dump-key>REQUEST_URI<\/span>\" => \"<span class=sf-dump-str title=\"18 characters\">\/expenses\/expenses<\/span>\"\n  \"<span class=sf-dump-key>SCRIPT_NAME<\/span>\" => \"<span class=sf-dump-str title=\"10 characters\">\/index.php<\/span>\"\n  \"<span class=sf-dump-key>PHP_SELF<\/span>\" => \"<span class=sf-dump-str title=\"10 characters\">\/index.php<\/span>\"\n  \"<span class=sf-dump-key>REQUEST_TIME_FLOAT<\/span>\" => <span class=sf-dump-num>1703155633.5247<\/span>\n  \"<span class=sf-dump-key>REQUEST_TIME<\/span>\" => <span class=sf-dump-num>1703155633<\/span>\n<\/samp>]\n<\/pre><script>Sfdump(\"sf-dump-923639649\", {\"maxDepth\":0})<\/script>\n", "request_cookies": "<pre class=sf-dump id=sf-dump-1902595103 data-indent-pad=\"  \"><span class=sf-dump-note>array:3<\/span> [<samp data-depth=1 class=sf-dump-expanded>\n  \"<span class=sf-dump-key>lang<\/span>\" => \"<span class=sf-dump-str title=\"2 characters\">en<\/span>\"\n  \"<span class=sf-dump-key>XSRF-TOKEN<\/span>\" => \"<span class=sf-dump-str title=\"40 characters\">TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI<\/span>\"\n  \"<span class=sf-dump-key>agriscloud_session<\/span>\" => \"<span class=sf-dump-str title=\"40 characters\">hCYlCEHNsasgUrUDQKSKGZbCV5T7parnMeTIm5RR<\/span>\"\n<\/samp>]\n<\/pre><script>Sfdump(\"sf-dump-1902595103\", {\"maxDepth\":0})<\/script>\n", "response_headers": "<pre class=sf-dump id=sf-dump-1487862302 data-indent-pad=\"  \"><span class=sf-dump-note>array:5<\/span> [<samp data-depth=1 class=sf-dump-expanded>\n  \"<span class=sf-dump-key>content-type<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"24 characters\">text\/html; charset=UTF-8<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>cache-control<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"17 characters\">no-cache, private<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>date<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"29 characters\">Thu, 21 Dec 2023 10:47:17 GMT<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>set-cookie<\/span>\" => <span class=sf-dump-note>array:2<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"428 characters\">XSRF-TOKEN=eyJpdiI6IkRGQkRVN1Y3bXZOaEdBb2RhdHJGWmc9PSIsInZhbHVlIjoiL0FlU3NvejVLYys5Wmllc3JJajdWbVZrT2RPU1QveXBOL0Y1SHBYVTlnMU5UWEkxbUFpZ25sWnk5TTZHS1o2Y2xVUTZnME5Obk52UThKcS9OYlVQVGdRQjQyNHYyOUE0dnpnYTg1cjVPY3hEeUhuVXdlRU9UWHNML1piQi9JaHYiLCJtYWMiOiIxMzljOGQxMzUyMmRlNThhOGRhMmNhMWQ0NmJjNjcwNzYwZjAyMjUyZmJkNTNlYWZiMjJhZDczNDM5ZmFhZjczIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; Max-Age=7200; path=\/; samesite=lax<\/span>\"\n    <span class=sf-dump-index>1<\/span> => \"<span class=sf-dump-str title=\"446 characters\">agriscloud_session=eyJpdiI6IlplSFlFdDlBcHVaMmw0clhDTDRuTlE9PSIsInZhbHVlIjoiS2d1bUF1eXFOd2Q3enJRU245RENnWFdxaFFMQmRsZVRNclk4RHBEamxiN2RZMVRGaDFvNUJqN2ZVNmZxK3JFSlh3VVhyWDZoNTlURHEwYzBCekFkV2RtVk1mK1ZVcU5EVzlJNU5aemc4TmZMZVdHUTdDa3Y3N29FU1Y1bWRnMDUiLCJtYWMiOiI4MmFiYmRkOTBhZjE3MzQyOTgxYmE3MjM2YjcwNDYwOTVkMWIwZjIzMmE1YTA3ZjVhMmNkNTE3YjIxY2RlZTJjIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; Max-Age=7200; path=\/; httponly; samesite=lax<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>Set-Cookie<\/span>\" => <span class=sf-dump-note>array:2<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    <span class=sf-dump-index>0<\/span> => \"<span class=sf-dump-str title=\"400 characters\">XSRF-TOKEN=eyJpdiI6IkRGQkRVN1Y3bXZOaEdBb2RhdHJGWmc9PSIsInZhbHVlIjoiL0FlU3NvejVLYys5Wmllc3JJajdWbVZrT2RPU1QveXBOL0Y1SHBYVTlnMU5UWEkxbUFpZ25sWnk5TTZHS1o2Y2xVUTZnME5Obk52UThKcS9OYlVQVGdRQjQyNHYyOUE0dnpnYTg1cjVPY3hEeUhuVXdlRU9UWHNML1piQi9JaHYiLCJtYWMiOiIxMzljOGQxMzUyMmRlNThhOGRhMmNhMWQ0NmJjNjcwNzYwZjAyMjUyZmJkNTNlYWZiMjJhZDczNDM5ZmFhZjczIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; path=\/<\/span>\"\n    <span class=sf-dump-index>1<\/span> => \"<span class=sf-dump-str title=\"418 characters\">agriscloud_session=eyJpdiI6IlplSFlFdDlBcHVaMmw0clhDTDRuTlE9PSIsInZhbHVlIjoiS2d1bUF1eXFOd2Q3enJRU245RENnWFdxaFFMQmRsZVRNclk4RHBEamxiN2RZMVRGaDFvNUJqN2ZVNmZxK3JFSlh3VVhyWDZoNTlURHEwYzBCekFkV2RtVk1mK1ZVcU5EVzlJNU5aemc4TmZMZVdHUTdDa3Y3N29FU1Y1bWRnMDUiLCJtYWMiOiI4MmFiYmRkOTBhZjE3MzQyOTgxYmE3MjM2YjcwNDYwOTVkMWIwZjIzMmE1YTA3ZjVhMmNkNTE3YjIxY2RlZTJjIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; path=\/; httponly<\/span>\"\n  <\/samp>]\n<\/samp>]\n<\/pre><script>Sfdump(\"sf-dump-1487862302\", {\"maxDepth\":0})<\/script>\n", "session_attributes": "<pre class=sf-dump id=sf-dump-973800683 data-indent-pad=\"  \"><span class=sf-dump-note>array:8<\/span> [<samp data-depth=1 class=sf-dump-expanded>\n  \"<span class=sf-dump-key>_token<\/span>\" => \"<span class=sf-dump-str title=\"40 characters\">TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI<\/span>\"\n  \"<span class=sf-dump-key>applocale_change<\/span>\" => \"<span class=sf-dump-str title=\"2 characters\">en<\/span>\"\n  \"<span class=sf-dump-key>_previous<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    \"<span class=sf-dump-key>url<\/span>\" => \"<span class=sf-dump-str title=\"35 characters\">http:\/\/agris.test\/expenses\/expenses<\/span>\"\n  <\/samp>]\n  \"<span class=sf-dump-key>_flash<\/span>\" => <span class=sf-dump-note>array:2<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    \"<span class=sf-dump-key>old<\/span>\" => []\n    \"<span class=sf-dump-key>new<\/span>\" => []\n  <\/samp>]\n  \"<span class=sf-dump-key>login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d<\/span>\" => <span class=sf-dump-num>1<\/span>\n  \"<span class=sf-dump-key>auth<\/span>\" => <span class=sf-dump-note>array:1<\/span> [<samp data-depth=2 class=sf-dump-compact>\n    \"<span class=sf-dump-key>password_confirmed_at<\/span>\" => <span class=sf-dump-num>1703139827<\/span>\n  <\/samp>]\n  \"<span class=sf-dump-key>impersonate<\/span>\" => <span class=sf-dump-num>2<\/span>\n  \"<span class=sf-dump-key>PHPDEBUGBAR_STACK_DATA<\/span>\" => []\n<\/samp>]\n<\/pre><script>Sfdump(\"sf-dump-973800683\", {\"maxDepth\":0})<\/script>\n" } }, "X725a189bc3504bb2819fbe2ed01fc72a");

    </script>
    <div class="phpdebugbar phpdebugbar-minimized phpdebugbar-closed">
        <div class="phpdebugbar-drag-capture"></div>
        <div class="phpdebugbar-resize-handle" style="display: none;"></div>
        <div class="phpdebugbar-header" style="display: none;">
            <div class="phpdebugbar-header-left"><a class="phpdebugbar-tab"><i
                        class="phpdebugbar-fa phpdebugbar-fa-list-alt"></i><span
                        class="phpdebugbar-text">Messages</span><span class="phpdebugbar-badge"></span></a><a
                    class="phpdebugbar-tab"><i class="phpdebugbar-fa phpdebugbar-fa-tasks"></i><span
                        class="phpdebugbar-text">Timeline</span><span class="phpdebugbar-badge"></span></a><a
                    class="phpdebugbar-tab"><i class="phpdebugbar-fa phpdebugbar-fa-bug"></i><span
                        class="phpdebugbar-text">Exceptions</span><span class="phpdebugbar-badge"></span></a><a
                    class="phpdebugbar-tab"><i class="phpdebugbar-fa phpdebugbar-fa-leaf"></i><span
                        class="phpdebugbar-text">Views</span><span
                        class="phpdebugbar-badge phpdebugbar-visible">24</span></a><a class="phpdebugbar-tab"><i
                        class="phpdebugbar-fa phpdebugbar-fa-share"></i><span class="phpdebugbar-text">Route</span><span
                        class="phpdebugbar-badge"></span></a><a class="phpdebugbar-tab"><i
                        class="phpdebugbar-fa phpdebugbar-fa-database"></i><span
                        class="phpdebugbar-text">Queries</span><span
                        class="phpdebugbar-badge phpdebugbar-visible">35</span></a><a class="phpdebugbar-tab"><i
                        class="phpdebugbar-fa phpdebugbar-fa-cubes"></i><span
                        class="phpdebugbar-text">Models</span><span
                        class="phpdebugbar-badge phpdebugbar-visible">241</span></a><a class="phpdebugbar-tab"><i
                        class="phpdebugbar-fa phpdebugbar-fa-inbox"></i><span class="phpdebugbar-text">Mails</span><span
                        class="phpdebugbar-badge"></span></a><a class="phpdebugbar-tab"><i
                        class="phpdebugbar-fa phpdebugbar-fa-list-alt"></i><span
                        class="phpdebugbar-text">Gate</span><span class="phpdebugbar-badge"></span></a><a
                    class="phpdebugbar-tab"><i class="phpdebugbar-fa phpdebugbar-fa-archive"></i><span
                        class="phpdebugbar-text">Session</span><span class="phpdebugbar-badge"></span></a><a
                    class="phpdebugbar-tab"><i class="phpdebugbar-fa phpdebugbar-fa-tags"></i><span
                        class="phpdebugbar-text">Request</span><span class="phpdebugbar-badge"></span></a></div>
            <div class="phpdebugbar-header-right"><a class="phpdebugbar-close-btn"></a><a
                    class="phpdebugbar-minimize-btn"></a><a class="phpdebugbar-maximize-btn"></a><a
                    class="phpdebugbar-open-btn" style=""></a><select
                    class="phpdebugbar-datasets-switcher select2init select2-hidden-accessible" data-select2-id="1"
                    tabindex="-1" aria-hidden="true" style="">
                    <option value="X725a189bc3504bb2819fbe2ed01fc72a" data-select2-id="3">#1 expenses (11:47:18)
                    </option>
                </select><span class="select2 select2-container select2-container--default form-control" dir="ltr"
                    data-select2-id="2" style="width: 265px;"><span class="selection"><span
                            class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true"
                            aria-expanded="false" tabindex="0" aria-disabled="false"
                            aria-labelledby="select2-7dfi-container" style="border: 0px;"><span
                                class="select2-selection__rendered" id="select2-7dfi-container" role="textbox"
                                aria-readonly="true" title="#1 expenses (11:47:18)"
                                style="color: rgb(136, 152, 170);">#1 expenses (11:47:18)</span><span
                                class="select2-selection__arrow" role="presentation" style="top: 10px;"><b
                                    role="presentation"></b></span></span></span><span class="dropdown-wrapper"
                        aria-hidden="true"></span></span><span class="phpdebugbar-indicator"><i
                        class="phpdebugbar-fa phpdebugbar-fa-code"></i><span class="phpdebugbar-text">8.1.10</span><span
                        class="phpdebugbar-tooltip">PHP Version</span></span><span class="phpdebugbar-indicator"><i
                        class="phpdebugbar-fa phpdebugbar-fa-clock-o"></i><span
                        class="phpdebugbar-text">5.03s</span><span class="phpdebugbar-tooltip">Request
                        Duration</span></span><span class="phpdebugbar-indicator"><i
                        class="phpdebugbar-fa phpdebugbar-fa-cogs"></i><span class="phpdebugbar-text">28MB</span><span
                        class="phpdebugbar-tooltip">Memory Usage</span></span><span class="phpdebugbar-indicator"><i
                        class="phpdebugbar-fa phpdebugbar-fa-share"></i><span class="phpdebugbar-text">GET
                        expenses/expenses</span><span class="phpdebugbar-tooltip">Route</span></span></div>
        </div>
        <div class="phpdebugbar-body" style="height: 50px; display: none;">
            <div class="phpdebugbar-panel">
                <div class="phpdebugbar-widgets-messages">
                    <ul class="phpdebugbar-widgets-list"></ul>
                    <div class="phpdebugbar-widgets-toolbar"><i class="phpdebugbar-fa phpdebugbar-fa-search"></i><input
                            type="text"></div>
                </div>
            </div>
            <div class="phpdebugbar-panel">
                <ul class="phpdebugbar-widgets-timeline">
                    <li>
                        <div class="phpdebugbar-widgets-measure"><span class="phpdebugbar-widgets-value"
                                style="left: 0%; width: 20.85%;"></span><span class="phpdebugbar-widgets-label">Booting
                                (1.05s)</span></div>
                    </li>
                    <li>
                        <div class="phpdebugbar-widgets-measure"><span class="phpdebugbar-widgets-value"
                                style="left: 21.36%; width: 78.64%;"></span><span
                                class="phpdebugbar-widgets-label">Application (3.96s)</span></div>
                    </li>
                    <li>
                        <table style="display: table; border: 0; width: 99%" class="phpdebugbar-widgets-params">
                            <tr>
                                <td class="phpdebugbar-widgets-name">1 x Application (78.64%)</td>
                                <td class="phpdebugbar-widgets-value">
                                    <div class="phpdebugbar-widgets-measure"><span class="phpdebugbar-widgets-value"
                                            style="width:78.64%"></span><span
                                            class="phpdebugbar-widgets-label">3.96s</span></div>
                                </td>
                            </tr>
                            <tr>
                                <td class="phpdebugbar-widgets-name">1 x Booting (20.85%)</td>
                                <td class="phpdebugbar-widgets-value">
                                    <div class="phpdebugbar-widgets-measure"><span class="phpdebugbar-widgets-value"
                                            style="width:20.85%"></span><span
                                            class="phpdebugbar-widgets-label">1.05s</span></div>
                                </td>
                            </tr>
                        </table>
                    </li>
                </ul>
            </div>
            <div class="phpdebugbar-panel">
                <div class="phpdebugbar-widgets-exceptions">
                    <ul class="phpdebugbar-widgets-list"></ul>
                </div>
            </div>
            <div class="phpdebugbar-panel">
                <div class="phpdebugbar-widgets-templates">
                    <div class="phpdebugbar-widgets-status"><span>24 templates were rendered</span></div>
                    <ul class="phpdebugbar-widgets-list">
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">expenses::expenses.index
                                (\modules\Expenses\Resources\views\expenses\index.blade.php)</span><span
                                title="Parameter count" class="phpdebugbar-widgets-param-count">1</span><span
                                title="Type" class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.tableactions
                                (\resources\views\partials\tableactions.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">general.index
                                (\resources\views\general\index.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">partials.flash
                                (\resources\views\partials\flash.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">19</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">pagination::bootstrap-4
                                (\resources\views\vendor\pagination\bootstrap-4.blade.php)</span><span
                                title="Parameter count" class="phpdebugbar-widgets-param-count">2</span><span
                                title="Type" class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>paginator</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>elements</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.footers.auth
                                (\resources\views\layouts\footers\auth.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">20</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.footers.nav
                                (\resources\views\layouts\footers\nav.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">20</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.app
                                (\resources\views\layouts\app.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">20</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">laravelpwa::meta
                                (\resources\views\vendor\laravelpwa\meta.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">1</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>config</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.rtl
                                (\resources\views\layouts\rtl.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">21</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">20</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>config</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.common
                                (\resources\views\layouts\common.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">21</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">20</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>config</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.navbars.sidebar
                                (\resources\views\layouts\navbars\sidebar.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">21</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">20</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>config</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.navbars.menus.owner
                                (\resources\views\layouts\navbars\menus\owner.blade.php)</span><span
                                title="Parameter count" class="phpdebugbar-widgets-param-count">21</span><span
                                title="Type" class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">20</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>config</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.navbars.navbar
                                (\resources\views\layouts\navbars\navbar.blade.php)</span><span title="Parameter count"
                                class="phpdebugbar-widgets-param-count">21</span><span title="Type"
                                class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">20</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>config</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" style="cursor: pointer;"><span
                                class="phpdebugbar-widgets-name">layouts.navbars.navs.auth
                                (\resources\views\layouts\navbars\navs\auth.blade.php)</span><span
                                title="Parameter count" class="phpdebugbar-widgets-param-count">21</span><span
                                title="Type" class="phpdebugbar-widgets-type">blade</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Params</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">0</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__env</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">1</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>app</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">2</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>errors</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">3</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>setup</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">4</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>__currentLoopData</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">5</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">6</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>loop</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">7</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>title</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">8</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">9</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">10</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">11</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name2</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">12</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_link3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">13</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>action_name3</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">14</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>items</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">15</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>item_names</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">16</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>webroute_path</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">17</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>fields</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">18</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>parameter_name</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">19</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>field</code></pre>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">20</td>
                                        <td class="phpdebugbar-widgets-value">
                                            <pre><code>config</code></pre>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                    </ul>
                    <div class="phpdebugbar-widgets-callgraph"></div>
                </div>
            </div>
            <div class="phpdebugbar-panel">
                <dl class="phpdebugbar-widgets-kvlist phpdebugbar-widgets-htmlvarlist">
                    <dt class="phpdebugbar-widgets-key"><span title="uri">uri</span></dt>
                    <dd class="phpdebugbar-widgets-value">GET expenses/expenses</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="middleware">middleware</span></dt>
                    <dd class="phpdebugbar-widgets-value">web, impersonate</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="controller">controller</span></dt>
                    <dd class="phpdebugbar-widgets-value">Modules\Expenses\Http\Controllers\ExpensesController@index
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="as">as</span></dt>
                    <dd class="phpdebugbar-widgets-value">expenses.expenses.index</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="namespace">namespace</span></dt>
                    <dd class="phpdebugbar-widgets-value">Modules\Expenses\Http\Controllers</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="prefix">prefix</span></dt>
                    <dd class="phpdebugbar-widgets-value">expenses/expenses</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="where">where</span></dt>
                    <dd class="phpdebugbar-widgets-value"></dd>
                    <dt class="phpdebugbar-widgets-key"><span title="file">file</span></dt>
                    <dd class="phpdebugbar-widgets-value"><a
                            href="phpstorm://open?file=C:\laragon\www\Agris\modules\Expenses\Http\Controllers\ExpensesController.php&amp;line=81">\modules\Expenses\Http\Controllers\ExpensesController.php:81-105</a>
                    </dd>
                </dl>
            </div>
            <div class="phpdebugbar-panel">
                <div class="phpdebugbar-widgets-sqlqueries">
                    <div class="phpdebugbar-widgets-status"><span>35 statements were executed, 20 of which were
                            duplicated, 15 unique</span><span title="Accumulated duration"
                            class="phpdebugbar-widgets-duration">352ms</span></div>
                    <div class="phpdebugbar-widgets-toolbar"><a class="phpdebugbar-widgets-filter"
                            rel="alright_agris">alright_agris</a></div>
                    <ul class="phpdebugbar-widgets-list">
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`users`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`users`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">890μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\vendor\laravel\framework\src\Illuminate\Auth\EloquentUserProvider.php:53</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">15.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Auth\EloquentUserProvider.php<span
                                                        class="phpdebugbar-text-muted">:53</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">16.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Auth\SessionGuard.php<span
                                                        class="phpdebugbar-text-muted">:262</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Auth\AuthManager.php<span
                                                        class="phpdebugbar-text-muted">:340</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;middleware::impersonate<span
                                                        class="phpdebugbar-text-muted">:22</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php<span
                                                        class="phpdebugbar-text-muted">:167</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> column_name <span class="hljs-keyword">as</span> <span class="hljs-string">`column_name`</span> <span class="hljs-keyword">from</span> information_schema.columns <span class="hljs-keyword">where</span> table_schema = <span class="hljs-string">'alright_agris'</span> <span class="hljs-keyword">and</span> table_name = <span class="hljs-string">'roles'</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">253ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\vendor\spatie\laravel-permission\src\Models\Role.php:26</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;alright_agris</li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">1.</span>&nbsp;roles</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">14.</span>&nbsp;\vendor\spatie\laravel-permission\src\Models\Role.php<span
                                                        class="phpdebugbar-text-muted">:26</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;\vendor\spatie\laravel-permission\src\Traits\HasRoles.php<span
                                                        class="phpdebugbar-text-muted">:47</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\spatie\laravel-permission\src\Traits\HasRoles.php<span
                                                        class="phpdebugbar-text-muted">:185</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:55</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:83</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> <span class="hljs-string">`roles`</span>.*, <span class="hljs-string">`model_has_roles`</span>.<span class="hljs-string">`model_id`</span> <span class="hljs-keyword">as</span> <span class="hljs-string">`pivot_model_id`</span>, <span class="hljs-string">`model_has_roles`</span>.<span class="hljs-string">`role_id`</span> <span class="hljs-keyword">as</span> <span class="hljs-string">`pivot_role_id`</span>, <span class="hljs-string">`model_has_roles`</span>.<span class="hljs-string">`model_type`</span> <span class="hljs-keyword">as</span> <span class="hljs-string">`pivot_model_type`</span> <span class="hljs-keyword">from</span> <span class="hljs-string">`roles`</span> <span class="hljs-keyword">inner</span> <span class="hljs-keyword">join</span> <span class="hljs-string">`model_has_roles`</span> <span class="hljs-keyword">on</span> <span class="hljs-string">`roles`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-string">`model_has_roles`</span>.<span class="hljs-string">`role_id`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`model_has_roles`</span>.<span class="hljs-string">`model_id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`model_has_roles`</span>.<span class="hljs-string">`model_type`</span> = <span class="hljs-string">'App\User'</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">1.53ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\vendor\spatie\laravel-permission\src\Traits\HasRoles.php:185</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">1.</span>&nbsp;App\User</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\vendor\spatie\laravel-permission\src\Traits\HasRoles.php<span
                                                        class="phpdebugbar-text-muted">:185</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:55</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">21.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:83</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Controller.php<span
                                                        class="phpdebugbar-text-muted">:54</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php<span
                                                        class="phpdebugbar-text-muted">:45</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> <span class="hljs-string">`name`</span>, <span class="hljs-string">`id`</span> <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">33.55ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\modules\Expenses\Http\Controllers\ExpensesController.php:71</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">16.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:71</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:84</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">18.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Controller.php<span
                                                        class="phpdebugbar-text-muted">:54</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php<span
                                                        class="phpdebugbar-text-muted">:45</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Route.php<span
                                                        class="phpdebugbar-text-muted">:262</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> <span class="hljs-string">`name`</span>, <span class="hljs-string">`id`</span> <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">800μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\modules\Expenses\Http\Controllers\ExpensesController.php:72</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">16.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:72</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:84</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">18.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Controller.php<span
                                                        class="phpdebugbar-text-muted">:54</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php<span
                                                        class="phpdebugbar-text-muted">:45</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Route.php<span
                                                        class="phpdebugbar-text-muted">:262</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> <span class="hljs-aggregate">count</span>(*) <span class="hljs-keyword">as</span> aggregate <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">830μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\modules\Expenses\Http\Controllers\ExpensesController.php:99</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">18.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:99</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Controller.php<span
                                                        class="phpdebugbar-text-muted">:54</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php<span
                                                        class="phpdebugbar-text-muted">:45</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">21.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Route.php<span
                                                        class="phpdebugbar-text-muted">:262</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Route.php<span
                                                        class="phpdebugbar-text-muted">:205</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">10</span> offset <span class="hljs-number">0</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">710μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\modules\Expenses\Http\Controllers\ExpensesController.php:99</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">18.</span>&nbsp;\modules\Expenses\Http\Controllers\ExpensesController.php<span
                                                        class="phpdebugbar-text-muted">:99</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Controller.php<span
                                                        class="phpdebugbar-text-muted">:54</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php<span
                                                        class="phpdebugbar-text-muted">:45</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">21.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Route.php<span
                                                        class="phpdebugbar-text-muted">:262</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Routing\Route.php<span
                                                        class="phpdebugbar-text-muted">:205</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-6"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">670μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-8"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">840μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-12"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">700μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-17"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">3</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">600μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;3</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-6"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">620μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-20"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">720μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-6"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">640μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-20"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">600μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-6"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">1.77ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-17"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">3</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">710μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;3</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-12"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">630μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-20"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">600μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-12"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">1.94ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-17"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">3</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">720μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;3</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-12"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">660μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-17"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">3</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">780μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;3</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-6"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">710μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-17"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">3</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">640μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;3</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-6"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_category`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_category`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">1.89ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:13</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:13</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item phpdebugbar-widgets-sql-duplicate phpdebugbar-widgets-sql-duplicate-8"
                            connection="alright_agris" style="cursor: pointer;"><code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`expenses_vendor`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`expenses_vendor`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">680μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::d968254842230afdd94bbc352163cd4608dd3504:15</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::d968254842230afdd94bbc352163cd4608dd3504<span
                                                        class="phpdebugbar-text-muted">:15</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`companies`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`companies`</span>.<span class="hljs-string">`user_id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`companies`</span>.<span class="hljs-string">`user_id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`companies`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">1.05ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::824a51dd65dcf038041349f72777f75c4e05ce8c:54</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;view::824a51dd65dcf038041349f72777f75c4e05ce8c<span
                                                        class="phpdebugbar-text-muted">:54</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`users`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`users`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`users`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">890μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\app\Restorant.php:57</span><span title="Connection"
                                class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\app\Restorant.php<span
                                                        class="phpdebugbar-text-muted">:57</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">21.</span>&nbsp;\app\User.php<span
                                                        class="phpdebugbar-text-muted">:116</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">22.</span>&nbsp;view::824a51dd65dcf038041349f72777f75c4e05ce8c<span
                                                        class="phpdebugbar-text-muted">:103</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">25.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`plan`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`plan`</span>.<span class="hljs-string">`id`</span> = <span class="hljs-number">3</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">13.31ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\app\Restorant.php:57</span><span title="Connection"
                                class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;3</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">16.</span>&nbsp;\app\Restorant.php<span
                                                        class="phpdebugbar-text-muted">:57</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;\app\User.php<span
                                                        class="phpdebugbar-text-muted">:116</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">18.</span>&nbsp;view::824a51dd65dcf038041349f72777f75c4e05ce8c<span
                                                        class="phpdebugbar-text-muted">:103</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">21.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`categories`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`categories`</span>.<span class="hljs-string">`restorant_id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`categories`</span>.<span class="hljs-string">`restorant_id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> (<span class="hljs-string">`categories`</span>.<span class="hljs-string">`active`</span> = <span class="hljs-number">1</span>) <span class="hljs-keyword">and</span> <span class="hljs-string">`categories`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">order</span> <span class="hljs-keyword">by</span> <span class="hljs-string">`order_index`</span> <span class="hljs-keyword">asc</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">990μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\app\Restorant.php:72</span><span title="Connection"
                                class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">1.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\app\Restorant.php<span
                                                        class="phpdebugbar-text-muted">:72</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\app\User.php<span
                                                        class="phpdebugbar-text-muted">:116</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">21.</span>&nbsp;view::824a51dd65dcf038041349f72777f75c4e05ce8c<span
                                                        class="phpdebugbar-text-muted">:103</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> <span class="hljs-aggregate">count</span>(*) <span class="hljs-keyword">as</span> aggregate <span class="hljs-keyword">from</span> <span class="hljs-string">`items`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`category_id`</span> <span class="hljs-keyword">in</span> (<span class="hljs-number">1</span>, <span class="hljs-number">2</span>, <span class="hljs-number">3</span>) <span class="hljs-keyword">and</span> <span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`items`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">890μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\app\Restorant.php:72</span><span title="Connection"
                                class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">1.</span>&nbsp;2</li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">2.</span>&nbsp;3</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">15.</span>&nbsp;\app\Restorant.php<span
                                                        class="phpdebugbar-text-muted">:72</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">16.</span>&nbsp;\app\User.php<span
                                                        class="phpdebugbar-text-muted">:116</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;view::824a51dd65dcf038041349f72777f75c4e05ce8c<span
                                                        class="phpdebugbar-text-muted">:103</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`orders`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`orders`</span>.<span class="hljs-string">`restorant_id`</span> = <span class="hljs-number">1</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`orders`</span>.<span class="hljs-string">`restorant_id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`orders`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">25.12ms</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\app\Restorant.php:103</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;1</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\app\Restorant.php<span
                                                        class="phpdebugbar-text-muted">:103</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\app\User.php<span
                                                        class="phpdebugbar-text-muted">:116</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">21.</span>&nbsp;view::824a51dd65dcf038041349f72777f75c4e05ce8c<span
                                                        class="phpdebugbar-text-muted">:103</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">23.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">24.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`configs`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`key`</span> = <span class="hljs-string">'plugins'</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`model_type`</span> = <span class="hljs-string">'App\Plans'</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`model_id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span> limit <span class="hljs-number">1</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">810μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">\app\Traits\HasConfig.php:12</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;plugins</li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">1.</span>&nbsp;App\Plans</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">15.</span>&nbsp;\app\Traits\HasConfig.php<span
                                                        class="phpdebugbar-text-muted">:12</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">16.</span>&nbsp;\app\Traits\HasConfig.php<span
                                                        class="phpdebugbar-text-muted">:17</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;\app\Restorant.php<span
                                                        class="phpdebugbar-text-muted">:145</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">18.</span>&nbsp;\app\User.php<span
                                                        class="phpdebugbar-text-muted">:116</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;view::824a51dd65dcf038041349f72777f75c4e05ce8c<span
                                                        class="phpdebugbar-text-muted">:103</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                        <li class="phpdebugbar-widgets-list-item" connection="alright_agris" style="cursor: pointer;">
                            <code
                                class="phpdebugbar-widgets-sql"><span class="hljs-operator"><span class="hljs-keyword">select</span> * <span class="hljs-keyword">from</span> <span class="hljs-string">`companies`</span> <span class="hljs-keyword">where</span> <span class="hljs-string">`companies`</span>.<span class="hljs-string">`user_id`</span> = <span class="hljs-number">2</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`companies`</span>.<span class="hljs-string">`user_id`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">not</span> <span class="hljs-keyword">null</span> <span class="hljs-keyword">and</span> <span class="hljs-string">`companies`</span>.<span class="hljs-string">`deleted_at`</span> <span class="hljs-keyword">is</span> <span class="hljs-keyword">null</span></span></code><span
                                title="Duration" class="phpdebugbar-widgets-duration">860μs</span><span
                                title="Prepared statement ID"
                                class="phpdebugbar-widgets-stmt-id">view::e65a91c1946bcb4d830637dfa62a7761271c7c42:20</span><span
                                title="Connection" class="phpdebugbar-widgets-database">alright_agris</span>
                            <table class="phpdebugbar-widgets-params">
                                <tbody>
                                    <tr>
                                        <th colspan="2">Metadata</th>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Bindings <i
                                                class="phpdebugbar-fa phpdebugbar-fa-thumb-tack phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">0.</span>&nbsp;2</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="phpdebugbar-widgets-name">Backtrace <i
                                                class="phpdebugbar-fa phpdebugbar-fa-list-ul phpdebugbar-text-muted"></i>
                                        </td>
                                        <td class="phpdebugbar-widgets-value">
                                            <ul class="phpdebugbar-widgets-table-list">
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">15.</span>&nbsp;view::e65a91c1946bcb4d830637dfa62a7761271c7c42<span
                                                        class="phpdebugbar-text-muted">:20</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">17.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php<span
                                                        class="phpdebugbar-text-muted">:108</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">18.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php<span
                                                        class="phpdebugbar-text-muted">:58</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">19.</span>&nbsp;\vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:61</span></li>
                                                <li class="phpdebugbar-widgets-table-list-item"><span
                                                        class="phpdebugbar-text-muted">20.</span>&nbsp;\vendor\facade\ignition\src\Views\Engines\CompilerEngine.php<span
                                                        class="phpdebugbar-text-muted">:37</span></li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="phpdebugbar-panel">
                <dl class="phpdebugbar-widgets-kvlist phpdebugbar-widgets-htmlvarlist">
                    <dt class="phpdebugbar-widgets-key"><span title="App\Order">App\Order</span></dt>
                    <dd class="phpdebugbar-widgets-value">201</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="App\Categories">App\Categories</span></dt>
                    <dd class="phpdebugbar-widgets-value">3</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="App\Restorant">App\Restorant</span></dt>
                    <dd class="phpdebugbar-widgets-value">4</dd>
                    <dt class="phpdebugbar-widgets-key"><span
                            title="Modules\Expenses\Models\Vendors">Modules\Expenses\Models\Vendors</span></dt>
                    <dd class="phpdebugbar-widgets-value">10</dd>
                    <dt class="phpdebugbar-widgets-key"><span
                            title="Modules\Expenses\Models\Categories">Modules\Expenses\Models\Categories</span></dt>
                    <dd class="phpdebugbar-widgets-value">10</dd>
                    <dt class="phpdebugbar-widgets-key"><span
                            title="Modules\Expenses\Models\Expenses">Modules\Expenses\Models\Expenses</span></dt>
                    <dd class="phpdebugbar-widgets-value">10</dd>
                    <dt class="phpdebugbar-widgets-key"><span
                            title="Spatie\Permission\Models\Role">Spatie\Permission\Models\Role</span></dt>
                    <dd class="phpdebugbar-widgets-value">1</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="App\User">App\User</span></dt>
                    <dd class="phpdebugbar-widgets-value">2</dd>
                </dl>
            </div>
            <div class="phpdebugbar-panel">
                <div class="phpdebugbar-widgets-mails">
                    <ul class="phpdebugbar-widgets-list"></ul>
                </div>
            </div>
            <div class="phpdebugbar-panel">
                <div class="phpdebugbar-widgets-messages">
                    <ul class="phpdebugbar-widgets-list"></ul>
                    <div class="phpdebugbar-widgets-toolbar"><i class="phpdebugbar-fa phpdebugbar-fa-search"></i><input
                            type="text"></div>
                </div>
            </div>
            <div class="phpdebugbar-panel">
                <dl class="phpdebugbar-widgets-kvlist phpdebugbar-widgets-varlist">
                    <dt class="phpdebugbar-widgets-key"><span title="_token">_token</span></dt>
                    <dd class="phpdebugbar-widgets-value">TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="applocale_change">applocale_change</span></dt>
                    <dd class="phpdebugbar-widgets-value">en</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="_previous">_previous</span></dt>
                    <dd class="phpdebugbar-widgets-value">array:1 [
                        "url" =&gt; "http://agris.test/expenses/expenses"
                        ]</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="_flash">_flash</span></dt>
                    <dd class="phpdebugbar-widgets-value">array:2 [
                        "old" =&gt; []
                        "new" =&gt; []
                        ]</dd>
                    <dt class="phpdebugbar-widgets-key"><span
                            title="login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d">login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d</span>
                    </dt>
                    <dd class="phpdebugbar-widgets-value">1</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="auth">auth</span></dt>
                    <dd class="phpdebugbar-widgets-value">array:1 [
                        "password_confirmed_at" =&gt; 1703139827
                        ]</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="impersonate">impersonate</span></dt>
                    <dd class="phpdebugbar-widgets-value">2</dd>
                    <dt class="phpdebugbar-widgets-key"><span
                            title="PHPDEBUGBAR_STACK_DATA">PHPDEBUGBAR_STACK_DATA</span></dt>
                    <dd class="phpdebugbar-widgets-value">[]</dd>
                </dl>
            </div>
            <div class="phpdebugbar-panel">
                <dl class="phpdebugbar-widgets-kvlist phpdebugbar-widgets-htmlvarlist">
                    <dt class="phpdebugbar-widgets-key"><span title="path_info">path_info</span></dt>
                    <dd class="phpdebugbar-widgets-value">/expenses/expenses</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="status_code">status_code</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-1017168178" data-indent-pad="  "><span class="sf-dump-num">200</span>
</pre>
                        <script>Sfdump("sf-dump-1017168178", { "maxDepth": 0 })</script>
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="status_text">status_text</span></dt>
                    <dd class="phpdebugbar-widgets-value">OK</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="format">format</span></dt>
                    <dd class="phpdebugbar-widgets-value">html</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="content_type">content_type</span></dt>
                    <dd class="phpdebugbar-widgets-value">text/html; charset=UTF-8</dd>
                    <dt class="phpdebugbar-widgets-key"><span title="request_query">request_query</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-1115408659" data-indent-pad="  ">[]
</pre>
                        <script>Sfdump("sf-dump-1115408659", { "maxDepth": 0 })</script>
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="request_request">request_request</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-357274707" data-indent-pad="  ">[]
</pre>
                        <script>Sfdump("sf-dump-357274707", { "maxDepth": 0 })</script>
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="request_headers">request_headers</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-387702016" data-indent-pad="  " tabindex="0"><div class="sf-dump-search-wrapper sf-dump-search-hidden"> <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0</span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"></path></svg> </button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"></path></svg> </button> </div><span class="sf-dump-note">array:9</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▼</span></a><samp data-depth="1" class="sf-dump-expanded">
  "<span class="sf-dump-key">host</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="10 characters">agris.test</span>"
  </samp>]
  "<span class="sf-dump-key">connection</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="10 characters">keep-alive</span>"
  </samp>]
  "<span class="sf-dump-key">upgrade-insecure-requests</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str">1</span>"
  </samp>]
  "<span class="sf-dump-key">user-agent</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="111 characters">Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36</span>"
  </samp>]
  "<span class="sf-dump-key">accept</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="135 characters">text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7</span>"
  </samp>]
  "<span class="sf-dump-key">referer</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="28 characters">http://agris.test/live-stock</span>"
  </samp>]
  "<span class="sf-dump-key">accept-encoding</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="13 characters">gzip, deflate</span>"
  </samp>]
  "<span class="sf-dump-key">accept-language</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="14 characters">en-US,en;q=0.9</span>"
  </samp>]
  "<span class="sf-dump-key">cookie</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str sf-dump-str-collapse" title="983 characters"><span class="sf-dump-str-collapse">lang=eyJpdiI6ImtXQU9ORWkvbE15bTdMblAwbjlxb3c9PSIsInZhbHVlIjoieGV0L1gzWFRGQXF6Nk44ZThhVkFEaDE3bHlMMnFGeDJoTnZuOFE2U0x1dDYrT1NwVUlmMzNNRFpTRzFteTNmQiIsIm1hYyI6Ijg2ZTUwYWUyNWMwMzMxNjYwMDE2MTcwMDg0ZDE3MDUyNTJkYjIzMTI0YWQwNmQzNTJiYzNkYjYyOTFiYjMzNjciLCJ0YWciOiIifQ%3D%3D; XSRF-TOKEN=eyJpdiI6IkZMVnRqeVB4NXhPblp0OHd2OEtNdnc9PSIsInZhbHVlIjoiNldKK0FTOXAraWpXckJOeUxFZENYVCs4bW94VHQ0VEQyTkxuODVya2F5WUZhZEl5elBnWk5ITy9xZld2YkFyS1hseHlBdVlSZFJsMnFaSUdwUE9rWVl1SDAzYkhZQUtvdHQrV3FEUjV6Q1hVeklPdkJZM3lzbkhtRmhQNktuWk0iLCJtYWMiOiI0ZTI1N2EyZGE3MTE5OTM3MmEwZjVhZTZkZjQ4YWZiZjg2NjY4MDE2YmJkYWMxZTZiZGNlZTI1NTYwM2E1MjkyIiwidGFnIjoiIn0%3D; agriscloud_session=eyJpdiI6InhYRWxhZXVCdWovOFo2N2lhR3R1Q0E9PSIsInZhbHVlIjoiY2dQckJEUld1WEJxbmJuV1FvcDJReXVGbGJxWExVTkxqaXJ3NEtEWjFZZEVUaU1BMGcwRnFQeGd2UHJxNDBSRm55RzVEUjVqOExLSUtVK1NMSithVW9RV2hjNEhIUGpidlczZFFIUTlGN2d2U2hYWEo2OEFrZHZLUVNSTnNnaUkiLCJtYWMiOiJiMGVhZDlmODA4ZGQwNGI4MTdkNDAyYmM5ZjJmMDVkYzNkNDEwNTFlMDgxOTVjNWM0NTc0ZjJiNThlMzQ5ZjhlIiwidGFnIjoiIn0%3D<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span><span class="sf-dump-str-expand">lang=eyJpdiI6ImtXQU9ORWkvbE15bTdMblAwbjlxb3c9PSIsInZhbHVlIjoieGV0L1gzWFRGQXF6Nk44ZThhVkFEaDE3bHlMMnFGeDJoTnZuOFE2U0x1dDYrT1NwVUlmMzNNRFpTRzFteTNmQiIsIm1hYyI6Ijg<a class="sf-dump-ref sf-dump-str-toggle" title="823 remaining characters"> ▶</a></span></span>"
  </samp>]
</samp>]
</pre>
                        <script>Sfdump("sf-dump-387702016", { "maxDepth": 0 })</script>
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="request_server">request_server</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-923639649" data-indent-pad="  " tabindex="0"><div class="sf-dump-search-wrapper sf-dump-search-hidden"> <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0</span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"></path></svg> </button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"></path></svg> </button> </div><span class="sf-dump-note">array:38</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▼</span></a><samp data-depth="1" class="sf-dump-expanded">
  "<span class="sf-dump-key">REDIRECT_STATUS</span>" =&gt; "<span class="sf-dump-str" title="3 characters">200</span>"
  "<span class="sf-dump-key">HTTP_HOST</span>" =&gt; "<span class="sf-dump-str" title="10 characters">agris.test</span>"
  "<span class="sf-dump-key">HTTP_CONNECTION</span>" =&gt; "<span class="sf-dump-str" title="10 characters">keep-alive</span>"
  "<span class="sf-dump-key">HTTP_UPGRADE_INSECURE_REQUESTS</span>" =&gt; "<span class="sf-dump-str">1</span>"
  "<span class="sf-dump-key">HTTP_USER_AGENT</span>" =&gt; "<span class="sf-dump-str" title="111 characters">Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36</span>"
  "<span class="sf-dump-key">HTTP_ACCEPT</span>" =&gt; "<span class="sf-dump-str" title="135 characters">text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7</span>"
  "<span class="sf-dump-key">HTTP_REFERER</span>" =&gt; "<span class="sf-dump-str" title="28 characters">http://agris.test/live-stock</span>"
  "<span class="sf-dump-key">HTTP_ACCEPT_ENCODING</span>" =&gt; "<span class="sf-dump-str" title="13 characters">gzip, deflate</span>"
  "<span class="sf-dump-key">HTTP_ACCEPT_LANGUAGE</span>" =&gt; "<span class="sf-dump-str" title="14 characters">en-US,en;q=0.9</span>"
  "<span class="sf-dump-key">HTTP_COOKIE</span>" =&gt; "<span class="sf-dump-str sf-dump-str-collapse" title="983 characters"><span class="sf-dump-str-collapse">lang=eyJpdiI6ImtXQU9ORWkvbE15bTdMblAwbjlxb3c9PSIsInZhbHVlIjoieGV0L1gzWFRGQXF6Nk44ZThhVkFEaDE3bHlMMnFGeDJoTnZuOFE2U0x1dDYrT1NwVUlmMzNNRFpTRzFteTNmQiIsIm1hYyI6Ijg2ZTUwYWUyNWMwMzMxNjYwMDE2MTcwMDg0ZDE3MDUyNTJkYjIzMTI0YWQwNmQzNTJiYzNkYjYyOTFiYjMzNjciLCJ0YWciOiIifQ%3D%3D; XSRF-TOKEN=eyJpdiI6IkZMVnRqeVB4NXhPblp0OHd2OEtNdnc9PSIsInZhbHVlIjoiNldKK0FTOXAraWpXckJOeUxFZENYVCs4bW94VHQ0VEQyTkxuODVya2F5WUZhZEl5elBnWk5ITy9xZld2YkFyS1hseHlBdVlSZFJsMnFaSUdwUE9rWVl1SDAzYkhZQUtvdHQrV3FEUjV6Q1hVeklPdkJZM3lzbkhtRmhQNktuWk0iLCJtYWMiOiI0ZTI1N2EyZGE3MTE5OTM3MmEwZjVhZTZkZjQ4YWZiZjg2NjY4MDE2YmJkYWMxZTZiZGNlZTI1NTYwM2E1MjkyIiwidGFnIjoiIn0%3D; agriscloud_session=eyJpdiI6InhYRWxhZXVCdWovOFo2N2lhR3R1Q0E9PSIsInZhbHVlIjoiY2dQckJEUld1WEJxbmJuV1FvcDJReXVGbGJxWExVTkxqaXJ3NEtEWjFZZEVUaU1BMGcwRnFQeGd2UHJxNDBSRm55RzVEUjVqOExLSUtVK1NMSithVW9RV2hjNEhIUGpidlczZFFIUTlGN2d2U2hYWEo2OEFrZHZLUVNSTnNnaUkiLCJtYWMiOiJiMGVhZDlmODA4ZGQwNGI4MTdkNDAyYmM5ZjJmMDVkYzNkNDEwNTFlMDgxOTVjNWM0NTc0ZjJiNThlMzQ5ZjhlIiwidGFnIjoiIn0%3D<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span><span class="sf-dump-str-expand">lang=eyJpdiI6ImtXQU9ORWkvbE15bTdMblAwbjlxb3c9PSIsInZhbHVlIjoieGV0L1gzWFRGQXF6Nk44ZThhVkFEaDE3bHlMMnFGeDJoTnZuOFE2U0x1dDYrT1NwVUlmMzNNRFpTRzFteTNmQiIsIm1hYyI6Ijg<a class="sf-dump-ref sf-dump-str-toggle" title="823 remaining characters"> ▶</a></span></span>"
  "<span class="sf-dump-key">PATH</span>" =&gt; "<span class="sf-dump-str sf-dump-str-collapse" title="555 characters"><span class="sf-dump-str-collapse">C:\WINDOWS\system32;C:\WINDOWS;C:\WINDOWS\System32\Wbem;C:\WINDOWS\System32\WindowsPowerShell\v1.0\;C:\WINDOWS\System32\OpenSSH\;C:\flutter;C:\Program Files\Git\cmd;C:\xampp\php;F:\xampp\php;C:\ProgramData\ComposerSetup\bin;C:\Program Files\nodejs\;C:\Users\absar\.dnx\bin;C:\Users\absar\AppData\Local\Microsoft\WindowsApps;C:\flutter\bin;C:\Users\absar\AppData\Local\Microsoft\WindowsApps;C:\scr\flutter\bin;;C:\Users\absar\AppData\Local\Programs\Microsoft VS Code\bin;C:\Users\absar\AppData\Roaming\Composer\vendor\bin;C:\Users\absar\AppData\Roaming\npm<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span><span class="sf-dump-str-expand">C:\WINDOWS\system32;C:\WINDOWS;C:\WINDOWS\System32\Wbem;C:\WINDOWS\System32\WindowsPowerShell\v1.0\;C:\WINDOWS\System32\OpenSSH\;C:\flutter;C:\Program Files\Git<a class="sf-dump-ref sf-dump-str-toggle" title="395 remaining characters"> ▶</a></span></span>"
  "<span class="sf-dump-key">SystemRoot</span>" =&gt; "<span class="sf-dump-str" title="10 characters">C:\WINDOWS</span>"
  "<span class="sf-dump-key">COMSPEC</span>" =&gt; "<span class="sf-dump-str" title="27 characters">C:\WINDOWS\system32\cmd.exe</span>"
  "<span class="sf-dump-key">PATHEXT</span>" =&gt; "<span class="sf-dump-str" title="53 characters">.COM;.EXE;.BAT;.CMD;.VBS;.VBE;.JS;.JSE;.WSF;.WSH;.MSC</span>"
  "<span class="sf-dump-key">WINDIR</span>" =&gt; "<span class="sf-dump-str" title="10 characters">C:\WINDOWS</span>"
  "<span class="sf-dump-key">SERVER_SIGNATURE</span>" =&gt; ""
  "<span class="sf-dump-key">SERVER_SOFTWARE</span>" =&gt; "<span class="sf-dump-str" title="47 characters">Apache/2.4.54 (Win64) OpenSSL/1.1.1q PHP/8.1.10</span>"
  "<span class="sf-dump-key">SERVER_NAME</span>" =&gt; "<span class="sf-dump-str" title="10 characters">agris.test</span>"
  "<span class="sf-dump-key">SERVER_ADDR</span>" =&gt; "<span class="sf-dump-str" title="9 characters">127.0.0.1</span>"
  "<span class="sf-dump-key">SERVER_PORT</span>" =&gt; "<span class="sf-dump-str" title="2 characters">80</span>"
  "<span class="sf-dump-key">REMOTE_ADDR</span>" =&gt; "<span class="sf-dump-str" title="9 characters">127.0.0.1</span>"
  "<span class="sf-dump-key">DOCUMENT_ROOT</span>" =&gt; "<span class="sf-dump-str" title="27 characters">C:/laragon/www/Agris/public</span>"
  "<span class="sf-dump-key">REQUEST_SCHEME</span>" =&gt; "<span class="sf-dump-str" title="4 characters">http</span>"
  "<span class="sf-dump-key">CONTEXT_PREFIX</span>" =&gt; ""
  "<span class="sf-dump-key">CONTEXT_DOCUMENT_ROOT</span>" =&gt; "<span class="sf-dump-str" title="27 characters">C:/laragon/www/Agris/public</span>"
  "<span class="sf-dump-key">SERVER_ADMIN</span>" =&gt; "<span class="sf-dump-str" title="17 characters">admin@example.com</span>"
  "<span class="sf-dump-key">SCRIPT_FILENAME</span>" =&gt; "<span class="sf-dump-str" title="37 characters">C:/laragon/www/Agris/public/index.php</span>"
  "<span class="sf-dump-key">REMOTE_PORT</span>" =&gt; "<span class="sf-dump-str" title="5 characters">59488</span>"
  "<span class="sf-dump-key">REDIRECT_URL</span>" =&gt; "<span class="sf-dump-str" title="18 characters">/expenses/expenses</span>"
  "<span class="sf-dump-key">GATEWAY_INTERFACE</span>" =&gt; "<span class="sf-dump-str" title="7 characters">CGI/1.1</span>"
  "<span class="sf-dump-key">SERVER_PROTOCOL</span>" =&gt; "<span class="sf-dump-str" title="8 characters">HTTP/1.1</span>"
  "<span class="sf-dump-key">REQUEST_METHOD</span>" =&gt; "<span class="sf-dump-str" title="3 characters">GET</span>"
  "<span class="sf-dump-key">QUERY_STRING</span>" =&gt; ""
  "<span class="sf-dump-key">REQUEST_URI</span>" =&gt; "<span class="sf-dump-str" title="18 characters">/expenses/expenses</span>"
  "<span class="sf-dump-key">SCRIPT_NAME</span>" =&gt; "<span class="sf-dump-str" title="10 characters">/index.php</span>"
  "<span class="sf-dump-key">PHP_SELF</span>" =&gt; "<span class="sf-dump-str" title="10 characters">/index.php</span>"
  "<span class="sf-dump-key">REQUEST_TIME_FLOAT</span>" =&gt; <span class="sf-dump-num">1703155633.5247</span>
  "<span class="sf-dump-key">REQUEST_TIME</span>" =&gt; <span class="sf-dump-num">1703155633</span>
</samp>]
</pre>
                        <script>Sfdump("sf-dump-923639649", { "maxDepth": 0 })</script>
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="request_cookies">request_cookies</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-1902595103" data-indent-pad="  " tabindex="0"><div class="sf-dump-search-wrapper sf-dump-search-hidden"> <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0</span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"></path></svg> </button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"></path></svg> </button> </div><span class="sf-dump-note">array:3</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▼</span></a><samp data-depth="1" class="sf-dump-expanded">
  "<span class="sf-dump-key">lang</span>" =&gt; "<span class="sf-dump-str" title="2 characters">en</span>"
  "<span class="sf-dump-key">XSRF-TOKEN</span>" =&gt; "<span class="sf-dump-str" title="40 characters">TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI</span>"
  "<span class="sf-dump-key">agriscloud_session</span>" =&gt; "<span class="sf-dump-str" title="40 characters">hCYlCEHNsasgUrUDQKSKGZbCV5T7parnMeTIm5RR</span>"
</samp>]
</pre>
                        <script>Sfdump("sf-dump-1902595103", { "maxDepth": 0 })</script>
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="response_headers">response_headers</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-1487862302" data-indent-pad="  " tabindex="0"><div class="sf-dump-search-wrapper sf-dump-search-hidden"> <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0</span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"></path></svg> </button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"></path></svg> </button> </div><span class="sf-dump-note">array:5</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▼</span></a><samp data-depth="1" class="sf-dump-expanded">
  "<span class="sf-dump-key">content-type</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="24 characters">text/html; charset=UTF-8</span>"
  </samp>]
  "<span class="sf-dump-key">cache-control</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="17 characters">no-cache, private</span>"
  </samp>]
  "<span class="sf-dump-key">date</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str" title="29 characters">Thu, 21 Dec 2023 10:47:17 GMT</span>"
  </samp>]
  "<span class="sf-dump-key">set-cookie</span>" =&gt; <span class="sf-dump-note">array:2</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str sf-dump-str-collapse" title="428 characters"><span class="sf-dump-str-collapse">XSRF-TOKEN=eyJpdiI6IkRGQkRVN1Y3bXZOaEdBb2RhdHJGWmc9PSIsInZhbHVlIjoiL0FlU3NvejVLYys5Wmllc3JJajdWbVZrT2RPU1QveXBOL0Y1SHBYVTlnMU5UWEkxbUFpZ25sWnk5TTZHS1o2Y2xVUTZnME5Obk52UThKcS9OYlVQVGdRQjQyNHYyOUE0dnpnYTg1cjVPY3hEeUhuVXdlRU9UWHNML1piQi9JaHYiLCJtYWMiOiIxMzljOGQxMzUyMmRlNThhOGRhMmNhMWQ0NmJjNjcwNzYwZjAyMjUyZmJkNTNlYWZiMjJhZDczNDM5ZmFhZjczIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; Max-Age=7200; path=/; samesite=lax<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span><span class="sf-dump-str-expand">XSRF-TOKEN=eyJpdiI6IkRGQkRVN1Y3bXZOaEdBb2RhdHJGWmc9PSIsInZhbHVlIjoiL0FlU3NvejVLYys5Wmllc3JJajdWbVZrT2RPU1QveXBOL0Y1SHBYVTlnMU5UWEkxbUFpZ25sWnk5TTZHS1o2Y2xVUTZnM<a class="sf-dump-ref sf-dump-str-toggle" title="268 remaining characters"> ▶</a></span></span>"
    <span class="sf-dump-index">1</span> =&gt; "<span class="sf-dump-str sf-dump-str-collapse" title="446 characters"><span class="sf-dump-str-collapse">agriscloud_session=eyJpdiI6IlplSFlFdDlBcHVaMmw0clhDTDRuTlE9PSIsInZhbHVlIjoiS2d1bUF1eXFOd2Q3enJRU245RENnWFdxaFFMQmRsZVRNclk4RHBEamxiN2RZMVRGaDFvNUJqN2ZVNmZxK3JFSlh3VVhyWDZoNTlURHEwYzBCekFkV2RtVk1mK1ZVcU5EVzlJNU5aemc4TmZMZVdHUTdDa3Y3N29FU1Y1bWRnMDUiLCJtYWMiOiI4MmFiYmRkOTBhZjE3MzQyOTgxYmE3MjM2YjcwNDYwOTVkMWIwZjIzMmE1YTA3ZjVhMmNkNTE3YjIxY2RlZTJjIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; Max-Age=7200; path=/; httponly; samesite=lax<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span><span class="sf-dump-str-expand">agriscloud_session=eyJpdiI6IlplSFlFdDlBcHVaMmw0clhDTDRuTlE9PSIsInZhbHVlIjoiS2d1bUF1eXFOd2Q3enJRU245RENnWFdxaFFMQmRsZVRNclk4RHBEamxiN2RZMVRGaDFvNUJqN2ZVNmZxK3JFS<a class="sf-dump-ref sf-dump-str-toggle" title="286 remaining characters"> ▶</a></span></span>"
  </samp>]
  "<span class="sf-dump-key">Set-Cookie</span>" =&gt; <span class="sf-dump-note">array:2</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    <span class="sf-dump-index">0</span> =&gt; "<span class="sf-dump-str sf-dump-str-collapse" title="400 characters"><span class="sf-dump-str-collapse">XSRF-TOKEN=eyJpdiI6IkRGQkRVN1Y3bXZOaEdBb2RhdHJGWmc9PSIsInZhbHVlIjoiL0FlU3NvejVLYys5Wmllc3JJajdWbVZrT2RPU1QveXBOL0Y1SHBYVTlnMU5UWEkxbUFpZ25sWnk5TTZHS1o2Y2xVUTZnME5Obk52UThKcS9OYlVQVGdRQjQyNHYyOUE0dnpnYTg1cjVPY3hEeUhuVXdlRU9UWHNML1piQi9JaHYiLCJtYWMiOiIxMzljOGQxMzUyMmRlNThhOGRhMmNhMWQ0NmJjNjcwNzYwZjAyMjUyZmJkNTNlYWZiMjJhZDczNDM5ZmFhZjczIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; path=/<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span><span class="sf-dump-str-expand">XSRF-TOKEN=eyJpdiI6IkRGQkRVN1Y3bXZOaEdBb2RhdHJGWmc9PSIsInZhbHVlIjoiL0FlU3NvejVLYys5Wmllc3JJajdWbVZrT2RPU1QveXBOL0Y1SHBYVTlnMU5UWEkxbUFpZ25sWnk5TTZHS1o2Y2xVUTZnM<a class="sf-dump-ref sf-dump-str-toggle" title="240 remaining characters"> ▶</a></span></span>"
    <span class="sf-dump-index">1</span> =&gt; "<span class="sf-dump-str sf-dump-str-collapse" title="418 characters"><span class="sf-dump-str-collapse">agriscloud_session=eyJpdiI6IlplSFlFdDlBcHVaMmw0clhDTDRuTlE9PSIsInZhbHVlIjoiS2d1bUF1eXFOd2Q3enJRU245RENnWFdxaFFMQmRsZVRNclk4RHBEamxiN2RZMVRGaDFvNUJqN2ZVNmZxK3JFSlh3VVhyWDZoNTlURHEwYzBCekFkV2RtVk1mK1ZVcU5EVzlJNU5aemc4TmZMZVdHUTdDa3Y3N29FU1Y1bWRnMDUiLCJtYWMiOiI4MmFiYmRkOTBhZjE3MzQyOTgxYmE3MjM2YjcwNDYwOTVkMWIwZjIzMmE1YTA3ZjVhMmNkNTE3YjIxY2RlZTJjIiwidGFnIjoiIn0%3D; expires=Thu, 21-Dec-2023 12:47:18 GMT; path=/; httponly<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span><span class="sf-dump-str-expand">agriscloud_session=eyJpdiI6IlplSFlFdDlBcHVaMmw0clhDTDRuTlE9PSIsInZhbHVlIjoiS2d1bUF1eXFOd2Q3enJRU245RENnWFdxaFFMQmRsZVRNclk4RHBEamxiN2RZMVRGaDFvNUJqN2ZVNmZxK3JFS<a class="sf-dump-ref sf-dump-str-toggle" title="258 remaining characters"> ▶</a></span></span>"
  </samp>]
</samp>]
</pre>
                        <script>Sfdump("sf-dump-1487862302", { "maxDepth": 0 })</script>
                    </dd>
                    <dt class="phpdebugbar-widgets-key"><span title="session_attributes">session_attributes</span></dt>
                    <dd class="phpdebugbar-widgets-value">
                        <pre class="sf-dump" id="sf-dump-973800683" data-indent-pad="  " tabindex="0"><div class="sf-dump-search-wrapper sf-dump-search-hidden"> <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0</span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"></path></svg> </button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"></path></svg> </button> </div><span class="sf-dump-note">array:8</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▼</span></a><samp data-depth="1" class="sf-dump-expanded">
  "<span class="sf-dump-key">_token</span>" =&gt; "<span class="sf-dump-str" title="40 characters">TDhqxHA0p05bjlSamIo4SySEOWc2zY5T8lEbThNI</span>"
  "<span class="sf-dump-key">applocale_change</span>" =&gt; "<span class="sf-dump-str" title="2 characters">en</span>"
  "<span class="sf-dump-key">_previous</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    "<span class="sf-dump-key">url</span>" =&gt; "<span class="sf-dump-str" title="35 characters">http://agris.test/expenses/expenses</span>"
  </samp>]
  "<span class="sf-dump-key">_flash</span>" =&gt; <span class="sf-dump-note">array:2</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    "<span class="sf-dump-key">old</span>" =&gt; []
    "<span class="sf-dump-key">new</span>" =&gt; []
  </samp>]
  "<span class="sf-dump-key">login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d</span>" =&gt; <span class="sf-dump-num">1</span>
  "<span class="sf-dump-key">auth</span>" =&gt; <span class="sf-dump-note">array:1</span> [<a class="sf-dump-ref sf-dump-toggle" title="[Ctrl+click] Expand all children"><span>▶</span></a><samp data-depth="2" class="sf-dump-compact">
    "<span class="sf-dump-key">password_confirmed_at</span>" =&gt; <span class="sf-dump-num">1703139827</span>
  </samp>]
  "<span class="sf-dump-key">impersonate</span>" =&gt; <span class="sf-dump-num">2</span>
  "<span class="sf-dump-key">PHPDEBUGBAR_STACK_DATA</span>" =&gt; []
</samp>]
</pre>
                        <script>Sfdump("sf-dump-973800683", { "maxDepth": 0 })</script>
                    </dd>
                </dl>
            </div>
        </div><a class="phpdebugbar-restore-btn" style=""></a>
    </div>
    <div class="phpdebugbar-openhandler" style="display: none;">
        <div class="phpdebugbar-openhandler-header">PHP DebugBar | Open<a><i
                    class="phpdebugbar-fa phpdebugbar-fa-times"></i></a></div>
        <table>
            <thead>
                <tr>
                    <th width="150">Date</th>
                    <th width="55">Method</th>
                    <th>URL</th>
                    <th width="125">IP</th>
                    <th width="100">Filter data</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
        <div class="phpdebugbar-openhandler-actions"><a>Load more</a><a>Show only current URL</a><a>Show
                all</a><a>Delete all</a>
            <form><br><b>Filter results</b><br>Method: <select name="method"
                    class="select2init select2-hidden-accessible" data-select2-id="4" tabindex="-1" aria-hidden="true">
                    <option data-select2-id="6"></option>
                    <option>GET</option>
                    <option>POST</option>
                    <option>PUT</option>
                    <option>DELETE</option>
                </select><span class="select2 select2-container select2-container--default" dir="ltr"
                    data-select2-id="5" style="width: auto;"><span class="selection"><span
                            class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true"
                            aria-expanded="false" tabindex="0" aria-disabled="false"
                            aria-labelledby="select2-method-da-container"><span class="select2-selection__rendered"
                                id="select2-method-da-container" role="textbox" aria-readonly="true"></span><span
                                class="select2-selection__arrow" role="presentation"><b
                                    role="presentation"></b></span></span></span><span class="dropdown-wrapper"
                        aria-hidden="true"></span></span><br>Uri: <input type="text" name="uri"><br>IP: <input
                    type="text" name="ip"><br><button type="submit">Search</button></form>
        </div>
    </div>
    <div class="phpdebugbar-openhandler-overlay" style="display: none;"></div>


</body>

</html>