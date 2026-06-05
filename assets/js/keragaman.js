function renderKeragaman() {
    const container = document.getElementById('grid-keragaman');
    if (!container) return;

    const halamanSekarang = window.location.pathname;
    const diJakarta = halamanSekarang.includes('jakarta.php');

    const data = [
        { 
            judul: "Tarian Daerah", 
            desc: "Jelajahi Berbagai Tarian Daerah Nusantara", 
            img: "assets/image/tarian.png", 
            link: diJakarta ? "tarianjkt.php" : "tarian.php"
        },
        { 
            judul: "Pakaian Adat", 
            desc: "Jelajahi Berbagai Pakaian Adat Nusantara", 
            img: "assets/image/pakaian.png", 
            link: diJakarta ? "pakaianjkt.php" : "pakaian.php"
        },
        { 
            judul: "Rumah Adat", 
            desc: "Jelajahi Berbagai Rumah Adat Nusantara", 
            img: "assets/image/rumah.png", 
            link: diJakarta ? "rumahjkt.php" : "rumah.php"
        },
        { 
            judul: "Makanan Khas", 
            desc: "Jelajahi Berbagai Makanan Khas Nusantara", 
            img: "assets/image/makanan.png", 
            link: diJakarta ? "makananjkt.php" : "makanan.php"
        }
    ];

    container.innerHTML = data.map(item => `
        <a href="${item.link}" class="card-link">
            <div class="card">
                <img src="${item.img}" alt="${item.judul}">
                <h3>${item.judul}</h3>
                <p>${item.desc}</p>
            </div>
        </a>
    `).join('');
}