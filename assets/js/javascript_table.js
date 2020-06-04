
    $(document).ready(function () {
        $('.table-responsive-stack').find("th").each(function (i) {
            $('.table-responsive-stack .td:nth-child(' + (i + 1) + ')').prepend('<span class="table-responsive-stack-thead">' + $(this).text() + ':</span> ');
            $('.table-responsive-stack-thead').hide();
        });
        $('.table-responsive-stack').each(function () {
            var thCount = $(this).find("th").length;
            var rowGrow = 100 / thCount + '%';
            //console.log(rowGrow);
            $(this).find("th, td").css('flex-basis', rowGrow);
            $('.small_head').hide();
        });

        function flexTable() {
            if ($(window).width() < 1025) {
                $('.small_head').show();
                $(".table-responsive-stack").each(function (i) {
                    console.log($(this).text());
                    $(this).find(".table-responsive-stack-thead").show();
                    $(this).find('thead').hide();
                });
            } else {


                $(".table-responsive-stack").each(function (i) {
                    $(this).find(".table-responsive-stack-thead").hide();
                    $(this).find('thead').show();
                    $('.small_head').hide();
                });
            }
        }

        flexTable();
        window.onresize = function (event) {
            flexTable();
        };
    });
