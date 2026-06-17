document.addEventListener("DOMContentLoaded", function () {
    // Klik menu navigasi
    let list = document.querySelectorAll(".navigation li");
    list.forEach(item => {
        item.addEventListener("mouseover", function () {
            list.forEach(el => el.classList.remove("hovered"));
            this.classList.add("hovered");
        });
        item.addEventListener("mouseout", function () {
            this.classList.remove("hovered");
        });
        item.addEventListener("click", function () {
            list.forEach(el => el.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // Toggle menu
    let toggle = document.querySelector(".toggle");
    let navigation = document.querySelector(".navigation");
    let main = document.querySelector(".main");
    toggle.onclick = function () {
        navigation.classList.toggle("active");
        main.classList.toggle("active");
    };

    // Dapatkan elemen-elemen halaman
    let menuFormUsulan = document.querySelector("#menu-form-usulan");
    let menuUsulan = document.querySelector("#menu-usulan");
    let menuAkun = document.querySelector("#menu-akun");
    let menuLanding = document.querySelector("#menu-landing");
    let landingPage = document.querySelector("#landing");
    let kelolaAkun = document.querySelector("#kelola-akun");
    let formUsulan = document.querySelector("#form-usulan");
    let daftarUsulan = document.querySelector("#daftar-usulan");
    let topbar = document.querySelector("#topbar");

    // Sembunyikan elemen tertentu
    daftarUsulan.style.display = "none";
    topbar.style.display = "block";

    // Tambahkan event listener ke menu
    menuAkun.addEventListener("click", function (event) {
        event.preventDefault();
        kelolaAkun.style.display = "block";
        topbar.style.display = "flex";
        landingPage.style.display = "none";
        daftarUsulan.style.display = "none";
        formUsulan.style.display = "none";
    });

    menuFormUsulan.addEventListener("click", function (event) {
        event.preventDefault();
        formUsulan.style.display = "block";
        topbar.style.display = "flex";
        landingPage.style.display = "none";
        kelolaAkun.style.display = "none";
        daftarUsulan.style.display = "none";
    });

    menuUsulan.addEventListener("click", function (event) {
        event.preventDefault();
        daftarUsulan.style.display = "block";
        topbar.style.display = "flex";
        landingPage.style.display = "none";
        kelolaAkun.style.display = "none";
        formUsulan.style.display = "none";
    });

    menuLanding.addEventListener("click", function (event) {
        event.preventDefault();
        landingPage.style.display = "block";
        topbar.style.display = "flex";
        kelolaAkun.style.display = "none";
        daftarUsulan.style.display = "none";
        formUsulan.style.display = "none";
    });
	
	// Autocomplete
	$(document).ready(function () {
    $("#input_nama").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: baseUrl, // URL endpoint dari PHP
                type: "GET",
                dataType: "json",
                data: { term: request.term },
                success: function (data) {
                    response(data);
                },
                error: function (xhr, status, error) {
                    console.error("Error fetching data:", xhr.status, error);
                }
            });
        },
        minLength: 2, // Minimal 2 karakter sebelum autocomplete aktif
        select: function (event, ui) {
            $("#input_nama").val(ui.item.value); // Isi input dengan nama
            $("#input_nip").val(ui.item.nip); // Isi input NIP
            $("#input_uker").val(ui.item.uker); // Isi input unit kerja
			$("#input_uker_id").val(ui.item.uker_id);
            return false; // Mencegah input ter-reset
        }
    }).autocomplete("instance")._renderItem = function (ul, item) {
        return $("<li>")
            .append("<div>" + item.label + "</div>") // Hanya menampilkan nama
            .appendTo(ul);
    };
	});
}); 