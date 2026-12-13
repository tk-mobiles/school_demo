(function (window, $) {
    'use strict';

    const token = $('meta[name="csrf-token"]').attr('content');
    if (token) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            }
        });
    }

    function getBaseUrl() {
        return $('#studentStayPage').data('base-url') || '/api/student-stays';
    }

    function getListUrl() {
        return $('#studentStayPage').data('list-url') || getBaseUrl();
    }

    function getStoreUrl() {
        return $('#studentStayPage').data('store-url') || getBaseUrl();
    }

    window.getStudentStays = function () {
        return $.ajax({
            url: getListUrl(),
            type: 'GET'
        });
    };

    window.getStudentStay = function (id) {
        return $.ajax({
            url: `${getBaseUrl()}/${id}`,
            type: 'GET'
        });
    };

    window.storeStudentStay = function (data) {
        return $.ajax({
            url: getStoreUrl(),
            type: 'POST',
            data: data
        });
    };

    window.updateStudentStay = function (id, data) {
        const payload = typeof data === 'string'
            ? `${data}&_method=PUT`
            : { ...(data || {}), _method: 'PUT' };

        return $.ajax({
            url: `${getBaseUrl()}/${id}`,
            type: 'POST',
            data: payload
        });
    };

    window.deleteStudentStay = function (id) {
        return $.ajax({
            url: `${getBaseUrl()}/${id}`,
            type: 'POST',
            data: {
                _method: 'DELETE'
            }
        });
    };
})(window, jQuery);