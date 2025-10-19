/* global jQuery */
(function($){
  'use strict';

  function sanitizeClass(str){
    return (String(str || '')).toLowerCase().replace(/[^a-z0-9_-]+/g, '-');
  }

  function filterAndPaginateCourses() {
    const filtersByTaxonomy = {};
    $('.course-catalog-sidebar input[type="checkbox"]:checked').each(function() {
      const $checkbox = $(this);
      const taxonomyGroup = $checkbox.attr('name');
      const isSubTerm = $checkbox.closest('.sub-term-list').length > 0;
      if (!filtersByTaxonomy[taxonomyGroup]) {
        filtersByTaxonomy[taxonomyGroup] = { mainTerms: [], subTerms: [] };
      }
      if (isSubTerm) {
        filtersByTaxonomy[taxonomyGroup].subTerms.push('subterm-' + sanitizeClass($checkbox.val()));
      } else {
        filtersByTaxonomy[taxonomyGroup].mainTerms.push('term-' + sanitizeClass($checkbox.val()));
      }
    });

    $('.course-card').each(function() {
      const $card = $(this);
      let matchesFilters = true;
      for (const [taxonomyGroup, filters] of Object.entries(filtersByTaxonomy)) {
        let matchesThisTaxonomy = false;
        if (filters.subTerms.length > 0) {
          matchesThisTaxonomy = filters.subTerms.some(filterClass => $card.hasClass(filterClass));
        } else if (filters.mainTerms.length > 0) {
          matchesThisTaxonomy = filters.mainTerms.some(filterClass => $card.hasClass(filterClass));
        } else {
          matchesThisTaxonomy = true;
        }
        if (!matchesThisTaxonomy) { matchesFilters = false; break; }
      }
      $card.toggleClass('visible-course', matchesFilters);
    });

    paginateVisibleCourses();
  }

  function paginateVisibleCourses(){
    const $cards = $('.course-card.visible-course');
    const perPage = 12;
    const $pager = $('#ccPagination');

    if (!$cards.length) {
      $('.course-card').hide();
      $pager.empty();
      return;
    }

    let currentPage = parseInt($pager.find('button[aria-current="page"]').data('page') || 1, 10);
    const totalPages = Math.ceil($cards.length / perPage);
    if (currentPage < 1) currentPage = 1;
    if (currentPage > totalPages) currentPage = totalPages;

    $cards.hide();
    const start = (currentPage - 1) * perPage;
    $cards.slice(start, start + perPage).show();

    const btn = (num, label) => '<button type="button" data-page="'+num+'"'
      + (num === currentPage ? ' aria-current="page"' : '') + '>' + label + '</button>';

    let html = '';
    if (totalPages > 1) {
      if (currentPage > 1) html += btn(currentPage-1, '‹ Prev');
      for (let i=1;i<=totalPages;i++){ html += btn(i, i); }
      if (currentPage < totalPages) html += btn(currentPage+1, 'Next ›');
    }
    $pager.html(html);
  }

  $(document).on('change', '.course-catalog-sidebar input[type="checkbox"]', filterAndPaginateCourses);
  $(document).on('click', '#ccPagination button', function(){
    $('#ccPagination button[aria-current="page"]').removeAttr('aria-current');
    $(this).attr('aria-current', 'page');
    paginateVisibleCourses();
  });

  window.bdcCourseCatalog = { filterAndPaginateCourses, paginateVisibleCourses };
  $(function(){ filterAndPaginateCourses(); });

})(jQuery);
