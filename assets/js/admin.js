/* document.addEventListener("DOMContentLoaded", function () {
    // Add active link class
    let list = document.querySelectorAll(".navigation li");
    list.forEach(item => {
        // Hover effect
        item.addEventListener("mouseover", function () {
            list.forEach(el => el.classList.remove("hovered")); // Remove 'hovered' from all items
            this.classList.add("hovered"); // Add 'hovered' to the hovered item
        });

        item.addEventListener("mouseout", function () {
            this.classList.remove("hovered");
        });

        // Maintain active class on click
        item.addEventListener("click", function () {
            list.forEach(el => el.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // Menu Toggle
    let toggle = document.querySelector(".toggle");
    let navigation = document.querySelector(".navigation");
    let main = document.querySelector(".main");

    toggle.onclick = function () {
        navigation.classList.toggle("active");
        main.classList.toggle("active");
    };

    // Get sections
    let menuDashboard = document.querySelector("#menu-dashboard");
    let menuKelola = document.querySelector("#menu-kelola");
    let menuAkun = document.querySelector("#menu-akun");
    let menuLanding = document.querySelector("#menu-landing");
	let menuForm = document.querySelector("#menu-form");
    let cardBox = document.querySelector("#cardBox");
    let landingPage = document.querySelector("#landing");
    let kelolaAkun = document.querySelector("#kelola-akun");
	let formUsulan = document.querySelector("#form-usulan");
    let kelolaUsulan = document.querySelector("#kelola-usulan");
    let daftarUsulan = document.querySelector("#daftar-usulan");
	let kelolaUnitKerja = document.querySelector("#kelola-unit-kerja");
    let topbar = document.querySelector("#topbar");

    // Hide dashboard, daftar usulan, and topbar on initial load
    cardBox.style.display = "none";
    daftarUsulan.style.display = "none";
    kelolaUsulan.style.display = "none";
    topbar.style.display = "none";
	formUsulan.style.display = "none";

    // Show Dashboard cards and Daftar Usulan when Dashboard is clicked
    menuDashboard.addEventListener("click", function (event) {
        event.preventDefault();

        // Show CardBox, Daftar Usulan, and Topbar
        cardBox.style.display = "grid";
        daftarUsulan.style.display = "block";
        topbar.style.display = "flex";

        // Hide other sections
        landingPage.style.display = "none";
        kelolaAkun.style.display = "none";
        kelolaUsulan.style.display = "none";
		formUsulan.style.display = "none";
    });
	
	menuForm.addEventListener("click", function (event) {
        event.preventDefault();

        // Show CardBox, Daftar Usulan, and Topbar
        formUsulan.style.display = "block";
        topbar.style.display = "flex";

        // Hide other sections
        landingPage.style.display = "none";
		cardBox.style.display = "none";
        kelolaAkun.style.display = "none";
        kelolaUsulan.style.display = "none";
		daftarUsulan.style.display = "none";
    });

    // Show Kelola Usulan when Kelola Usulan menu is clicked
    menuKelola.addEventListener("click", function (event) {
        event.preventDefault();

        // Show CardBox, Kelola Usulan, and Topbar
        cardBox.style.display = "grid";
        kelolaUsulan.style.display = "grid";
        topbar.style.display = "flex";

        // Hide other sections
        landingPage.style.display = "none";
        kelolaAkun.style.display = "none";
        daftarUsulan.style.display = "none";
		formUsulan.style.display = "none";
    });

    // Show Account Management when Akun Saya is clicked
    menuAkun.addEventListener("click", function (event) {
        event.preventDefault();

        // Show Kelola Akun and Topbar
        kelolaAkun.style.display = "block";
        topbar.style.display = "flex";

        // Hide other sections
        landingPage.style.display = "none";
        cardBox.style.display = "none";
        kelolaUsulan.style.display = "none";
        daftarUsulan.style.display = "none";
		formUsulan.style.display = "none";
    });

    // Show Landing Page when Halaman Admin (Landing) is clicked
    menuLanding.addEventListener("click", function (event) {
        event.preventDefault();

        // Show Landing Page and hide Topbar
        landingPage.style.display = "block";
        topbar.style.display = "none";

        // Hide other sections
        kelolaAkun.style.display = "none";
        cardBox.style.display = "none";
        kelolaUsulan.style.display = "none";
        daftarUsulan.style.display = "none";
		formUsulan.style.display = "none";
    });
}); */


/* $(document).ready(function () {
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
}); */

