document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".article-category-btn");
    const articles = Array.from(document.querySelectorAll(".article-card"));
    const perPage = 7;
    let currentPage = 1;
    let activeCategory = "All";

    function render() {
        const filtered = articles.filter(a =>
            activeCategory === "All" || a.dataset.category === activeCategory
        );

        const totalPages = Math.ceil(filtered.length / perPage);
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        articles.forEach(a => (a.style.display = "none"));
        filtered.slice(start, end).forEach(a => (a.style.display = "flex"));

        renderPagination(totalPages);
    }

    function renderPagination(total) {
        const wrap = document.getElementById("articlePagination");
        wrap.innerHTML = "";
        if (total <= 1) return;

        for (let i = 1; i <= total; i++) {
            const btn = document.createElement("button");
            btn.textContent = i;
            btn.className =
                "px-3 py-1.5 border rounded-md " +
                (i === currentPage ? "bg-primary text-white" : "");
            btn.onclick = () => {
                currentPage = i;
                render();
            };
            wrap.appendChild(btn);
        }
    }

    buttons.forEach(btn => {
        btn.onclick = () => {
            buttons.forEach(b =>
                b.classList.remove("bg-primary", "text-white")
            );
            btn.classList.add("bg-primary", "text-white");

            activeCategory = btn.dataset.category;
            currentPage = 1;
            render();
        };
    });

    render();
});
