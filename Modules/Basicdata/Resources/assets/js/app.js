import Axios from "axios";
import { createApp } from "vue";
import vuetytable from "vuetytable";
import menusorting from "./components/menusorting";
import templateMaker from "./components/templateMaker";
import store from "./store";
createApp({
    components: {
        vuetytable,
        "menu-sorting": menusorting,
        "template-maker": templateMaker,
    },
    data() {
        return {
            news_title: "",
            count_status: false,
            subMenuElements: [],
            status: false,
            news_ar_title: "",
            item_ar: "",
            item_en: "",
        };
    },
    computed: {
        checkTitleCountWords() {
            if (this.news_title.length == 275) {
                return true;
            } else {
                return false;
            }
        },
        checkArTitleCountWords() {
            if (this.news_ar_title.length == 275) {
                return true;
            } else {
                return false;
            }
        },
    },
    methods: {
        async getSubMenuElements(e, type) {


            if (e.target.value !== "0" && e.target.value !== "") {
                try {
                    this.status = true;
                    const response = await Axios.get(
                        route('subMenu', [e.target.value, type])
                    );
                    this.subMenuElements = response.data;
                } catch (error) {
                    console.error(error);
                }
            } else {
                this.subMenuElements = [];
            }
        },
        checkText() {
            if (this.item_ar || this.item_en) {
                document.querySelectorAll(".reactive").forEach((row) => {
                    row.style.display = "block";
                });
                document
                    .querySelector(".reactive-row")
                    .style.removeProperty("display");
            }
        },
    },
    mounted() {
        if (document.querySelectorAll(".news_title").length > 0) {
            this.news_title = document.querySelector(".news_title").textContent;
        }

        if (document.querySelectorAll(".news_title_ar").length > 0) {
            this.news_ar_title =
                document.querySelector(".news_title_ar").textContent;
        }
    },
})
    .use(store)
    .mount("#app");
