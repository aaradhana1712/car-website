$(document).ready(function() {
    // Ensure dropdown works on click
    $('.dropdown-toggle').dropdown();
    
    // Add hover functionality for better UX
    $('.dropdown').hover(
        function() {
            $(this).addClass('show');
            $(this).find('.dropdown-menu').addClass('show');
        },
        function() {
            $(this).removeClass('show');
            $(this).find('.dropdown-menu').removeClass('show');
        }
    );
    

    
    // Search container functionality
    $('.search-switch').on('click', function(e) {
        e.preventDefault();
        $('#searchContainer').slideDown(300);
        $('#searchInput').focus();
    });

    $('#searchClose').on('click', function() {
        $('#searchContainer').slideUp(300);
    });

    $(document).keyup(function(e) {
        if (e.keyCode === 27) {
            $('#searchContainer').slideUp(300);
        }
    });
});
document.querySelector('.search-close').addEventListener('click', function() {
    document.getElementById('searchContainer').style.display = 'none';
});