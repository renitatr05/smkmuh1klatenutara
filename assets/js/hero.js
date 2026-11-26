    document.addEventListener("DOMContentLoaded", () => {
        const track = document.getElementById("heroTrack");
        if (!track) return;

        const slidesCount = track.children.length - 1; // karena ada clone
        let activeIndex = 0;
        let withTransition = true;

        setInterval(() => {
            activeIndex++;
            track.style.transition = withTransition
                ? "transform 700ms ease-in-out"
                : "none";

            track.style.transform = `translateX(-${activeIndex * 100}%)`;

            // kalau sudah di slide clone → snap balik ke awal
            if (activeIndex === slidesCount) {
                setTimeout(() => {
                    withTransition = false;
                    activeIndex = 0;
                    track.style.transition = "none";
                    track.style.transform = "translateX(0%)";

                    requestAnimationFrame(() => {
                        withTransition = true;
                    });
                }, 700);
            }
        }, 2500);
    });
