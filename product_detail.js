var audio = document.getElementById("musik");
var tombol = document.getElementById("btn-musik");

if (audio && tombol) {
    var id = audio.getAttribute("data-id");
    var kunciWaktu = "musik_waktu_" + id;
    var kunciMati = "musik_mati_" + id;
    var mati = false;

    audio.volume = 0.4;

    try {
        var waktu = sessionStorage.getItem(kunciWaktu);
        if (waktu) {
            audio.currentTime = parseFloat(waktu);
        }
        if (sessionStorage.getItem(kunciMati) == "1") {
            mati = true;
        }
    } catch (e) {
    }

    function perbaruiTombol() {
        if (audio.paused) {
            tombol.classList.add("mati");
            tombol.title = "Putar musik";
        } else {
            tombol.classList.remove("mati");
            tombol.title = "Matikan musik";
        }
    }

    if (mati) {
        audio.pause();
    } else {
        var coba = audio.play();
        if (coba !== undefined) {
            coba.catch(function () {
                perbaruiTombol();
            });
        }
    }

    audio.addEventListener("play", perbaruiTombol);
    audio.addEventListener("pause", perbaruiTombol);

    tombol.addEventListener("click", function () {
        if (audio.paused) {
            audio.play();
            mati = false;
        } else {
            audio.pause();
            mati = true;
        }
    });

    window.addEventListener("beforeunload", function () {
        try {
            sessionStorage.setItem(kunciWaktu, audio.currentTime);
            if (mati) {
                sessionStorage.setItem(kunciMati, "1");
            } else {
                sessionStorage.setItem(kunciMati, "0");
            }
        } catch (e) {
        }
    });

    perbaruiTombol();
}