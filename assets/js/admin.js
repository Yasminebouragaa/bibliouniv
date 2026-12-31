
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});


document.querySelectorAll('.btn-supprimer').forEach(function (bouton) {
    bouton.addEventListener('click', async function () {
        if (!confirm('هل تريدين حذف الكتاب «' + bouton.dataset.titre + '»؟')) {
            return;
        }

        const donnees = new FormData();
        donnees.append('id', bouton.dataset.id);
        donnees.append('csrf', bouton.dataset.csrf);

        const message = document.getElementById('message');
        bouton.disabled = true;

        try {
            const reponse = await fetch('../ajax/supprimer_livre.php', { method: 'POST', body: donnees });
            const resultat = await reponse.json();

            message.textContent = resultat.message;
            message.className = 'alert alert--' + (resultat.succes ? 'success' : 'error');

            if (resultat.succes) {
                
                document.getElementById('livre-' + bouton.dataset.id).remove();
            }
        } catch (erreur) {
            message.textContent = 'تعذر الاتصال بالخادم.';
            message.className = 'alert alert--error';
        }

        message.hidden = false;
        bouton.disabled = false;
    });
});
