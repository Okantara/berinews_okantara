document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("searchTag");

    if (!input) return;

    input.addEventListener("keyup", function () {
        let keyword = this.value.toLowerCase();
        let items = document.querySelectorAll(".tag-item");

        items.forEach(function (item) {
            let text = item.querySelector(".tag-name").innerText.toLowerCase();
            item.style.display = text.includes(keyword) ? "flex" : "none";
        });
    });
});
