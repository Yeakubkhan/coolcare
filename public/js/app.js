// Mobile menu + today's date. Everything else is plain HTML + Tailwind.
(function () {
    const aside = document.querySelector("aside");
    const openBtn = document.getElementById("menu-open");
    let overlay = null;

    function openMenu() {
        aside.classList.remove("-translate-x-full");
        aside.classList.add("translate-x-0");
        overlay = document.createElement("button");
        overlay.setAttribute("aria-label", "মেনু বন্ধ করুন");
        overlay.className = "fixed inset-0 z-30 bg-slate-950/30 lg:hidden";
        overlay.addEventListener("click", closeMenu);
        document.body.appendChild(overlay);
    }

    function closeMenu() {
        aside.classList.add("-translate-x-full");
        aside.classList.remove("translate-x-0");
        if (overlay) overlay.remove();
        overlay = null;
    }

    if (openBtn && aside) openBtn.addEventListener("click", openMenu);
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && overlay) closeMenu();
    });

    const today = document.getElementById("today");
    if (today) {
        const label = new Date().toLocaleDateString("bn-BD", { day: "numeric", month: "long", year: "numeric" });
        today.lastChild.textContent = label;
    }
})();

//Modal js start
const modal = document.getElementById('customerModal');

function openCustomerModal() {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeCustomerModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

// Outside click
modal.addEventListener('click', function (e) {
    if (e.target === modal) {
        closeCustomerModal();
    }
});

// ESC key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeCustomerModal();
    }
});
//Modal js end