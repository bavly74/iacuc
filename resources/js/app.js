require("./bootstrap");

import AOS from "aos";
import "aos/dist/aos.css";
AOS.init();

const admission_tabs = document.querySelectorAll(".admission-tabs ul li");
admission_tabs.forEach((button) => {
    button.addEventListener("click", function () {
        admission_tabs.forEach((tab) => tab.classList.remove("active"));
        button.classList.add("active");
        const buttonDataTarget = +button.dataset.target;
        const detailsTabs = document.querySelectorAll(".tab-details");
        for (let i = 0; i < detailsTabs.length; i++) {
            if (buttonDataTarget == i) {
                detailsTabs[i].classList.add("active");
            } else {
                detailsTabs[i].classList.remove("active");
            }
        }
    });
});

const tabs = document.querySelectorAll(".tabs ul li");
tabs.forEach((tab) => {
    tab.addEventListener("click", function () {
        tabs.forEach((row) => {
            row.classList.remove("active");
            tab.classList.add("active");

            if (tab.dataset.target == ".news") {
                document
                    .querySelector(tab.dataset.target)
                    .classList.add("tab-active");
                document
                    .querySelector(".events")
                    .classList.remove("tab-active");
                document.querySelector(".ads").classList.remove("tab-active");
            } else if (tab.dataset.target == ".events") {
                document
                    .querySelector(tab.dataset.target)
                    .classList.add("tab-active");
                document.querySelector(".news").classList.remove("tab-active");
                document.querySelector(".ads").classList.remove("tab-active");
            } else {
                document
                    .querySelector(tab.dataset.target)
                    .classList.add("tab-active");
                document.querySelector(".news").classList.remove("tab-active");
                document
                    .querySelector(".events")
                    .classList.remove("tab-active");
            }
        });
    });
});

function showActiveTab(e) {
    // remove active li
    document.querySelector(".side-menu li.active").classList.remove("active");
    // get active li
    e.target.classList.add("active");
    let activeIndex = e.target.dataset.index;
    // get active tap
    const tabs = document.querySelectorAll(".details .tap");
    const [activeTab] = Array.from(tabs).filter(
        (tab) => tab.dataset.index == activeIndex
    );

    // hide active
    const prevActiveTab = document.querySelector(".details .tap.active");

    prevActiveTab.classList.remove("active");

    activeTab.classList.add("active");
}

document
    .querySelectorAll("#content .side-menu ul li")
    .forEach((li) => li.addEventListener("click", showActiveTab));
