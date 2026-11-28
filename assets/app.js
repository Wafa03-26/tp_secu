$(function () {
    $('#login').trigger('focus');

    $('#voir-mdp').on('click', function () {
        const $mdp = $('#password');
        const visible = $mdp.attr('type') === 'text';
        $mdp.attr('type', visible ? 'password' : 'text');
        $(this).find('i').toggleClass('bi-eye bi-eye-slash');
    });

    $('#form-login').on('submit', function (e) {
        let valide = true;

        ['login', 'password'].forEach(function (id) {
            const vide = String($('#' + id).val()).trim() === '';
            $('#' + id).toggleClass('is-invalid', vide);
            $('#erreur-' + id).toggleClass('d-block', vide);
            if (vide) valide = false;
        });

        if (!valide) {
            e.preventDefault();
            return;
        }

        $('#btn-connexion')
            .prop('disabled', true)
            .find('.spinner-border').removeClass('d-none');
    });

    $('#login, #password').on('input', function () {
        $(this).removeClass('is-invalid');
        $('#erreur-' + this.id).removeClass('d-block');
    });
});
