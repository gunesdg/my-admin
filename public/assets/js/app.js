// data-confirm özelliği olan her düğme tıklanınca önce onay ister
document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-confirm]');
    if (!btn) return;

    e.preventDefault();

    Swal.fire({
        title: 'Emin misin?',
        text: btn.getAttribute('data-confirm'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Evet, sil',
        cancelButtonText: 'Vazgeç',
        confirmButtonColor: '#dd4b39',
        reverseButtons: true
    }).then(function (sonuc) {
        if (!sonuc.isConfirmed) return;

        var form = btn.closest('form');
        // form.submit() düğmenin name/value değerini göndermez,
        // o yüzden "islem=sil" bilgisini gizli alan olarak ekliyoruz
        if (btn.name) {
            var gizli = document.createElement('input');
            gizli.type = 'hidden';
            gizli.name = btn.name;
            gizli.value = btn.value;
            form.appendChild(gizli);
        }
        form.submit();
    });
});