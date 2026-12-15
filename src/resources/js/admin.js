import $ from 'jquery';

let currentForm = null;

const modal = $('#confirmModal');

$('.form-update, .form-store, form-destroy, .form-logout').on('submit', function (e) {
    e.preventDefault();
    currentForm = this;
    modal.addClass('show').show();
});

$('#cancelModal, #closeModal').on('click', function () {
    modal.removeClass('show').hide();
    currentForm = null;
});

modal.on('click', function (e) {
    if (e.target === this) {
        modal.removeClass('show').hide();
        currentForm = null;
    }
});

$('#confirmSubmit').on('click', function () {
    if (currentForm) {
        const form = currentForm;
        currentForm = null;
        modal.removeClass('show').hide();
        form.submit();
    }
});