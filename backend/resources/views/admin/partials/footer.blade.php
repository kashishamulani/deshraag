<footer>
    <div class="pull-right">Deshraag Foundation Admin</div>
    <div class="clearfix"></div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
<script>
    $(function () {
        var currentUrl = window.location.href.split('?')[0].replace(/\/$/, '');

        // Mark current page and open its parent menu on load
        $('.child_menu a').each(function () {
            var href = this.href.split('?')[0].replace(/\/$/, '');
            if (href === currentUrl) {
                var $li = $(this).parent();
                $li.addClass('current-page');
                $li.closest('.side-menu > li').addClass('active');
            }
        });

        // Dropdown toggle
        $('.side-menu > li > a').on('click', function () {
            var $li = $(this).parent();
            var $child = $li.children('.child_menu');
            if (!$child.length) return;

            if ($li.hasClass('active')) {
                $child.slideUp(150, function () { $li.removeClass('active'); $child.removeAttr('style'); });
            } else {
                $('.side-menu > li.active').not($li).each(function () {
                    var $o = $(this);
                    $o.children('.child_menu').slideUp(150, function () {
                        $o.removeClass('active');
                        $(this).removeAttr('style');
                    });
                });
                $li.addClass('active');
                $child.hide().slideDown(150);
            }
        });
    });
</script>