(function () {
    var sekarang = new Date();
    var footerInfo = document.createElement('p');
    footerInfo.textContent = 'Terakhir dibuka: ' + sekarang.toLocaleString('id-ID');
    footerInfo.style.textAlign = 'center';
    footerInfo.style.opacity = '0.75';
    footerInfo.style.marginTop = '1rem';

    var container = document.querySelector('.container');
    if (container) {
        container.appendChild(footerInfo);
    }
})();
