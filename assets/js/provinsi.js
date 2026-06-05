function gantiProvinsi(wilayah) {
    currentWilayah = wilayah;
    const target = dataProvinsi[wilayah];

    document.getElementById('judul-provinsi').innerText = target.judul;

    const container = document.getElementById('grid-provinsi');
    container.innerHTML = '';

    const halamanSekarang = window.location.pathname;
    const diTarian = halamanSekarang.includes('tarian.php');

    target.cards.forEach(item => {
        let linkAkhir = item.link;
        if (diTarian && item.nama === "DKI JAKARTA") {
            linkAkhir = "tarianjkt.php";
        }

        container.innerHTML += `
            <a href="${linkAkhir}" class="card-link">
                <div class="card-provinsi">
                    <img src="${item.img}" alt="${item.nama}">
                    <h4>${item.nama}</h4>
                </div>
            </a>
        `;
    });
}

function navigasiProvinsi(arah) {
    if (arah === 'next') {
        gantiProvinsi(dataProvinsi[currentWilayah].next);
    } else {
        gantiProvinsi(dataProvinsi[currentWilayah].prev);
    }
}