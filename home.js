var wrapper = document.getElementById("banner-wrapper");
var banners = document.querySelectorAll(".banner");
var dots = document.querySelectorAll(".dot");
var sedangGeser = false;

function updateDots() {
    var nomor = Math.round(wrapper.scrollTop / wrapper.clientHeight);
    for (var i = 0; i < dots.length; i++) {
        if (i == nomor) {
            dots[i].classList.add("active");
        } else {
            dots[i].classList.remove("active");
        }
    }
}

wrapper.addEventListener("wheel", function (e) {
    var nomor = Math.round(wrapper.scrollTop / wrapper.clientHeight);

    if (e.deltaY > 0) {
        nomor = nomor + 1;
    } else {
        nomor = nomor - 1;
    }

    if (nomor < 0 || nomor >= banners.length) {
        return;
    }

    e.preventDefault();

    if (sedangGeser) {
        return;
    }

    sedangGeser = true;
    wrapper.scrollTo({ top: nomor * wrapper.clientHeight, behavior: "smooth" });
    setTimeout(function () {
        sedangGeser = false;
    }, 700);
}, { passive: false });

wrapper.addEventListener("scroll", updateDots);
updateDots();