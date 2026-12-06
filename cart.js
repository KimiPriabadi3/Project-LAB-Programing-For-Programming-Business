var barisBaris = document.querySelectorAll(".baris");
var total = document.getElementById("total");
var semua = document.getElementById("pilih-semua");

function format(angka) {
    return "Rp " + angka.toLocaleString("id-ID");
}

function hitung() {
    var jumlah = 0;
    var semuaTercentang = true;

    for (var i = 0; i < barisBaris.length; i++) {
        var baris = barisBaris[i];
        var harga = parseInt(baris.getAttribute("data-harga"));
        var qty = parseInt(baris.querySelector(".qty").value);
        var cek = baris.querySelector(".pilih");

        if (isNaN(qty) || qty < 1) {
            qty = 0;
        }

        var sub = harga * qty;
        baris.querySelector(".subtotal").textContent = format(sub);

        if (cek.checked) {
            jumlah = jumlah + sub;
        } else {
            semuaTercentang = false;
        }
    }

    total.textContent = format(jumlah);
    semua.checked = semuaTercentang;
}

for (var i = 0; i < barisBaris.length; i++) {
    barisBaris[i].querySelector(".pilih").addEventListener("change", hitung);
    barisBaris[i].querySelector(".qty").addEventListener("input", hitung);
    barisBaris[i].querySelector(".qty").addEventListener("keydown", function (e) {
        if (e.key == "Enter") {
            e.preventDefault();
        }
    });
}

semua.addEventListener("change", function () {
    for (var j = 0; j < barisBaris.length; j++) {
        barisBaris[j].querySelector(".pilih").checked = semua.checked;
    }
    hitung();
});

hitung();