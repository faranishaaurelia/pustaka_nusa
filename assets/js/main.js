// Fungsi untuk sistem rating bintang
function rate(star) {
    let stars = document.querySelectorAll('.stars i');
    stars.forEach((s, index) => {
        if (index < star) {
            s.classList.add('active');
        } else {
            s.classList.remove('active');
        }
    });
    
    // Opsional: Kamu bisa tambahkan logika untuk mengirim 
    // data rating ini ke database nantinya di sini
    console.log("User memberikan rating: " + star + " bintang");
}