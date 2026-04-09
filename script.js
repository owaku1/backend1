document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contactForm");

    form.addEventListener("submit", function (e) {
        const jmeno = document.getElementById("jmeno").value.trim();
        const email = document.getElementById("email").value.trim();
        const zprava = document.getElementById("zprava").value.trim();

        if (jmeno.length < 2) {
            alert("Jméno je moc krátké.");
            e.preventDefault();
            return;
        }

        if (!email.includes("@") || !email.includes(".")) {
            alert("Zadej platný email.");
            e.preventDefault();
            return;
        }

        if (zprava.length < 5) {
            alert("Zpráva je moc krátká.");
            e.preventDefault();
        }
    });
});