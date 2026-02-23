$(function () {

    function setActiveLink(url) {
        $(".sidebar-link").removeClass("active");
        $('.sidebar-link[href="' + url + '"]').addClass("active");
    }

    function loadContent(url, push = true) {
        if (!url || url === "#") return;

        $("#content-area").html(`
            <div class="text-center p-5">
                <div class="spinner-border text-primary"></div>
            </div>
        `);

        $.get(url)
            .done(function(data) {
                $("#content-area").html(data);
                if (push) history.pushState({ url }, '', url);
                setActiveLink(url);
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
                console.error("Failed to load content:", textStatus, errorThrown);
                $("#content-area").html(`
                    <div class="text-danger p-5">
                        Failed to load content. Please check the route or view.
                    </div>
                `);
            });
    }

    $(".sidebar-link").on("click", function(e) {
        e.preventDefault();
        const url = $(this).attr("href");
        loadContent(url);
    });

    window.onpopstate = function(e) {
        if (e.state?.url) loadContent(e.state.url, false);
    };

    const currentUrl = window.location.pathname;
    const defaultUrl = window.defaultUrl; 
    const linkExists = $('.sidebar-link[href="' + currentUrl + '"]').length;
    loadContent(linkExists ? currentUrl : defaultUrl, false);

});
