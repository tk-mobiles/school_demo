(function ($) {
    "use strict";

    const scrollKey = "sms_sidebar_scroll_position";

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE SIDEBAR
    |--------------------------------------------------------------------------
    */

    function initializeSidebar() {
        const sidebar = $("#sidebar");

        if (!sidebar.length) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | RESTORE SCROLL POSITION
        |--------------------------------------------------------------------------
        */

        const savedScroll = sessionStorage.getItem(scrollKey);

        if (savedScroll !== null) {
            try {
                const position = JSON.parse(savedScroll);

                sidebar.scrollTop(position.sidebar || 0);
                $(".sidebar-menu").scrollTop(position.menu || 0);
            } catch (error) {
                console.error("Sidebar scroll restore error:", error);
            }

            sessionStorage.removeItem(scrollKey);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE ACTIVE MENU
        |--------------------------------------------------------------------------
        */

        const currentPath = window.location.pathname.replace(/\/+$/, "") || "/";

        let matchedLink = null;
        let longestMatch = -1;

        sidebar.find("a:not(.menu-toggle)").each(function () {
            const link = $(this);
            const href = link.attr("href");

            if (!href || href === "#" || href.startsWith("javascript:")) {
                return;
            }

            let linkPath;

            try {
                linkPath = new URL(href, window.location.origin).pathname;
            } catch (error) {
                return;
            }

            linkPath = linkPath.replace(/\/+$/, "") || "/";

            const isMatch =
                currentPath === linkPath ||
                (linkPath !== "/" && currentPath.startsWith(linkPath + "/"));

            if (isMatch && linkPath.length > longestMatch) {
                matchedLink = link;
                longestMatch = linkPath.length;
            }
        });

        sidebar.find("a.active").removeClass("active");

        if (matchedLink) {
            matchedLink.addClass("active");

            const parentSubmenu = matchedLink.closest(".submenu");

            if (parentSubmenu.length) {
                // Open only the submenu belonging to the active page.
                // Do not close other opened submenus.
                bootstrap.Collapse.getOrCreateInstance(parentSubmenu[0], {
                    toggle: false,
                }).show();
            }
        }

        updateArrows();
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE SUBMENU ARROWS
    |--------------------------------------------------------------------------
    */

    function updateArrows() {
        $(".submenu").each(function () {
            const submenu = $(this);
            const menuId = submenu.attr("id");
            const isOpen = submenu.hasClass("show");

            $('.menu-toggle[href="#' + menuId + '"]').attr(
                "aria-expanded",
                isOpen ? "true" : "false",
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SAVE SCROLL POSITION BEFORE NAVIGATION
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("click.smsSidebarNavigation")
        .on(
            "click.smsSidebarNavigation",
            "#sidebar a:not(.menu-toggle)",
            function () {
                const link = $(this);

                if (link.is("[data-logout]")) {
                    return;
                }

                const href = link.attr("href");

                if (!href || href === "#") {
                    return;
                }

                const position = {
                    sidebar: $("#sidebar").scrollTop(),
                    menu: $(".sidebar-menu").scrollTop(),
                };

                sessionStorage.setItem(scrollKey, JSON.stringify(position));
            },
        );

    /*
    |--------------------------------------------------------------------------
    | SUBMENU TOGGLE
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("click.smsSidebarMenu")
        .on("click.smsSidebarMenu", ".menu-toggle", function (e) {
            e.preventDefault();
            e.stopPropagation();

            const menu = $(this);
            const target = menu.attr("href");

            if (!target || target === "#") {
                return;
            }

            const submenu = $(target);

            if (!submenu.length) {
                return;
            }

            // Toggle only the selected submenu.
            // Keep all other submenus open.
            const collapse = bootstrap.Collapse.getOrCreateInstance(
                submenu[0],
                { toggle: false },
            );

            if (submenu.hasClass("show")) {
                collapse.hide();
            } else {
                collapse.show();
            }
        });

    /*
    |--------------------------------------------------------------------------
    | SUBMENU EVENTS
    |--------------------------------------------------------------------------
    */

    $(document)
        .off(".smsSidebarCollapse")
        .on("shown.bs.collapse.smsSidebarCollapse", ".submenu", updateArrows)
        .on("hidden.bs.collapse.smsSidebarCollapse", ".submenu", updateArrows);

    /*
    |--------------------------------------------------------------------------
    | SIDEBAR COLLAPSE BUTTON
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("click.smsSidebarToggle")
        .on("click.smsSidebarToggle", "#sidebarToggle", function () {
            $("body").toggleClass("sidebar-collapsed");

            $(this).find("i").toggleClass("bi-chevron-left bi-chevron-right");
        });

    /*
    |--------------------------------------------------------------------------
    | LOGOUT CONFIRMATION
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("click.smsSidebarLogout")
        .on("click.smsSidebarLogout", "[data-logout]", function (e) {
            e.preventDefault();

            sessionStorage.removeItem(scrollKey);

            Swal.fire({
                title: "តើអ្នកចង់ចាកចេញមែនទេ?",
                text: "អ្នកនឹងត្រូវចាកចេញពីប្រព័ន្ធ។",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "ចាកចេញ",
                cancelButtonText: "បោះបង់",
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
            }).then(function (result) {
                if (result.isConfirmed) {
                    $("#logout-form").trigger("submit");
                }
            });
        });

    /*
    |--------------------------------------------------------------------------
    | TURBO NAVIGATION EVENTS
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("turbo:load.smsSidebar")
        .on("turbo:load.smsSidebar", function () {
            initializeSidebar();
        });

    /*
    |--------------------------------------------------------------------------
    | INITIAL PAGE LOAD
    |--------------------------------------------------------------------------
    */

    $(function () {
        initializeSidebar();
    });
})(jQuery);
