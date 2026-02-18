<template>
    <div>
        <steps :currentTab="page" />
        <div>
            <div
                class="page animate__animated animate__fadeInRight"
                data-page="1"
            >
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label>Title (English)</label>
                        <input
                            type="text"
                            name="title_en"
                            class="form-control"
                            v-model="title_en"
                        />
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label>Title Arabic</label>
                        <input
                            type="text"
                            name="title_en"
                            class="form-control"
                            v-model="title_ar"
                        />
                    </div>
                </div>
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label>Tags (English)</label>
                        <input
                            type="text"
                            name="tags_en"
                            class="form-control"
                            v-model="tags_en"
                        />
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label>Tags (Arabic)</label>
                        <input
                            type="text"
                            name="tags_ar"
                            class="form-control"
                            v-model="tags_ar"
                        />
                    </div>
                </div>
                <div class="form-group" v-if="locale.includes('en')">
                    <label>Description For SEO (English)</label>
                    <textarea
                        name="description"
                        cols="30"
                        rows="5"
                        class="form-control"
                        v-model="description_en"
                    ></textarea>
                </div>
                <div class="form-group" v-if="locale.includes('ar')">
                    <label>Description For SEO (Arabic)</label>
                    <textarea
                        name="description"
                        cols="30"
                        rows="5"
                        class="form-control"
                        v-model="description_ar"
                    ></textarea>
                </div>
                <div class="form-group">
                    <label>Published</label>
                    <div class="form-group">
                        <label for="yes" class="mr-2">Yes</label>
                        <input
                            type="radio"
                            name="published"
                            id="yes"
                            value="1"
                            class="yes"
                            v-model="published"
                        />
                        <label for="no" class="ml-2 mr-2">No</label>
                        <input
                            type="radio"
                            name="published"
                            id="no"
                            value="0"
                            class="no"
                            v-model="published"
                        />
                    </div>
                </div>
            </div>
            <div
                class="page none animate__animated animate__fadeInRight"
                data-page="2"
            >
                <div class="control">
                    <h2>Add Side Menu Items</h2>
                    <div class="buttons">
                        <button
                            class="btn btn-success p-2 bg-green-400"
                            @click="addRow"
                            type="button"
                        >
                            Add New Item <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="items">
                    <content-item
                        v-for="item in getItems"
                        :key="item.id"
                        :id="item.id"
                        :locale="locale"
                    />
                </div>
            </div>
            <div
                class="page none animate__animated animate__fadeInRight"
                data-page="3"
            >
                <h4 class="text-center block text-xl mt-4">
                    Order Side Menu Tabs
                </h4>
                <table class="table table-striped cursor-move">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-center text-capitalize">#</th>
                            <th class="text-center text-capitalize">
                                tab (Arabic)
                            </th>
                            <th class="text-center text-capitalize">
                                tab (English)
                            </th>
                            <th class="text-center text-capitalize">Action</th>
                        </tr>
                    </thead>
                    <draggable v-model="items" tag="tbody" item-key="id">
                        <template #item="{ element }">
                            <transition-group tag="tr" name="list-complete">
                                <td
                                    class="text-center list-complete-item"
                                    :key="element.id"
                                >
                                    {{ element.order_id }}
                                </td>
                                <td
                                    class="text-center list-complete-item"
                                    :key="element.id"
                                >
                                    {{ element.item_ar || "N/A" }}
                                </td>
                                <td
                                    class="text-center list-complete-item"
                                    :key="element.id"
                                >
                                    {{ element.item_en || "N/A" }}
                                </td>
                                <td
                                    class="text-center list-complete-item"
                                    :key="element.id"
                                >
                                    <i class="fa fa-th-list"></i>
                                </td>
                            </transition-group>
                        </template>
                    </draggable>
                </table>
            </div>
            <button
                class="btn btn-primary p-2 mt-5 mr-2 bg-blue-400 next"
                type="button"
                @click="next"
                v-if="!hasNext"
                ref="next"
            >
                Next
            </button>
            <button
                class="btn btn-primary p-2 mt-5 bg-green-400"
                type="button"
                @click="prev"
                v-if="hasPrevious"
            >
                Previous
            </button>
            <button
                class="btn btn-success p-2 mt-5 ml-2"
                type="button"
                @click="submit"
                v-show="hasSubmit"
            >
                Save
            </button>
            <!-- <side-menu-item v-for="item in getItems" :key="item.id" :id="item.id" /> -->
        </div>
    </div>
</template>

<script>
import Axios from "axios";
import swal from "sweetalert";
import sideMenuItem from "./sideMenuItem.vue";
import contentItem from "./contentItem.vue";
import steps from "./steps";
const $ = require("jquery");
import draggable from "vuedraggable";
import { v4 as uuidv4 } from "uuid";
export default {
    name: "templateMaker",
    props: {
        type: {
            type: String,
        },
        locale: {
            type: Array,
            required: true,
        },
    },
    components: {
        sideMenuItem,
        contentItem,
        steps,
        draggable,
    },
    data() {
        return {
            page: 1,
            hasPrevious: false,
            hasNext: false,
            items: [],
            item_en: "",
            item_ar: "",
            hasSubmit: false,
            title_ar: "",
            title_en: "",
            published: "",
            description_ar: "",
            description_en: "",
            tags_en: "",
            tags_ar: "",
        };
    },
    methods: {
        getStepElements(page) {
            const elements = Array.from(
                document.querySelectorAll(
                    `.page[data-page="${page}"] input , .page[data-page="${page}"] textarea:not(.ckeditor)`
                )
            );
            let hasErrors = false;
            elements.forEach((element) => {
                if (!element.value) {
                    hasErrors = true;
                }
            });
            if (page == 1) {
                const radioButtonYes = document.querySelector(
                    `.page[data-page="${page}"] input.yes`
                );
                const radioButtonNo = document.querySelector(
                    `.page[data-page="${page}"] input.no`
                );
                if (!radioButtonYes.checked && !radioButtonNo.checked) {
                    hasErrors = true;
                }
            }
            if (this.page == 2) {
                //   const elements = $(".ckeditor ~ div iframe")
                //         .contents()
                //         .find("body");
                //       Array.from(elements).forEach((el) => {
                //         if ($(el).text() == "") {
                //           hasErrors = true;
                //         }
                //       });
                //       // for now
                //   // this.$el.querySelectorAll(".tw-modal").forEach((modal) => {
                //   //   if (
                //   //     modal.querySelectorAll("input").length == 0 &&
                //   //     modal.querySelectorAll(".grid_one").length == 0
                //   //   ) {
                //   //     hasErrors = true;
                //   //   } else if (
                //   //     modal.querySelectorAll("input").length == 0 &&
                //   //     modal.querySelectorAll(".grid_one").length == 1
                //   //   ) {
                //   //     const elements = $(".ckeditor ~ div iframe")
                //   //       .contents()
                //   //       .find("body");
                //   //     Array.from(elements).forEach((el) => {
                //   //       if ($(el).text() == "") {
                //   //         hasErrors = true;
                //   //       }
                //   //     });
                //     } else {
                // modal.querySelectorAll("input").forEach((input) => {
                //   if (!input.value) {
                //     hasErrors = true;
                //   }
                // });
                const elements = $(".ckeditor ~ div iframe")
                    .contents()
                    .find("body");

                Array.from(elements).forEach((el) => {
                    if ($(el).html() == "<p><br></p>") {
                        hasErrors = true;
                    }
                });
                // }
                // });
            }
            // this.$nextTick().then(() => {
            //   const ckeditor_en = $("#cke_content_en iframe")
            //     .contents()
            //     .find("body")
            //     .text();
            //   const ckeditor_ar = $("#cke_content_ar iframe")
            //     .contents()
            //     .find("body")
            //     .text();
            //   if (ckeditor_en == "" || ckeditor_ar == "") {
            //     hasErrors = true;
            //   }
            // });
            return { hasErrors };
        },
        next() {
            // validate this step
            const { hasErrors } = this.getStepElements(this.page);
            if (!hasErrors) {
                this.hasPrevious = true;
                // get current element
                const [currentActiveElement] = this.getElement(this.page);
                currentActiveElement.classList.add("none");
                if (this.page == 2) {
                    this.items = [];
                    document
                        .querySelectorAll(".content-page")
                        .forEach((page) => {
                            this.items.push({
                                id: uuidv4(),
                                item_ar: page.querySelector(
                                    'input[name="item_ar"]'
                                )
                                    ? page.querySelector(
                                          'input[name="item_ar"]'
                                      ).value
                                    : "",
                                item_en: page.querySelector(
                                    'input[name="item_en"]'
                                )
                                    ? page.querySelector(
                                          'input[name="item_en"]'
                                      ).value
                                    : "",
                                content_en: page.querySelector(
                                    "#cke_content_en iframe"
                                )
                                    ? page
                                          .querySelector(
                                              "#cke_content_en iframe"
                                          )
                                          .contentWindow.document.querySelector(
                                              "body"
                                          ).innerHTML
                                    : "",
                                content_ar: page.querySelector(
                                    "#cke_content_ar iframe"
                                )
                                    ? page
                                          .querySelector(
                                              "#cke_content_ar iframe"
                                          )
                                          .contentWindow.document.querySelector(
                                              "body"
                                          ).innerHTML
                                    : "",

                                order_id: page.getAttribute("data-id"),
                            });
                        });
                }

                this.page++;

                if (this.page == 3) {
                    this.hasSubmit = true;
                }

                // get next step
                const [nextElement] = this.getElement(this.page);
                nextElement.classList.remove("none");
                // getTotalElements
                const stepsCount = document.querySelectorAll(".page").length;

                if (stepsCount == this.page) {
                    this.hasNext = true;
                }
            } else {
                swal({
                    title: "Please Fill All The Fields",
                    icon: "error",
                    closeOnClickOutside: false,
                });
            }
        },
        getElement(page) {
            const steps = document.querySelectorAll(".page");
            return Array.from(steps).filter(
                (value) => value.dataset.page == page
            );
        },
        prev() {
            // show next button
            this.hasNext = false;
            this.hasSubmit = false;
            // get current element
            const [currentActiveElement] = this.getElement(this.page);
            currentActiveElement.classList.add("none");
            this.page--;
            const [nextElement] = this.getElement(this.page);
            nextElement.classList.remove("none");

            if (this.page == 1) {
                this.hasPrevious = false;
                // document.querySelector(".next").textContent = "Next";
            }
            // else if (this.page == 2) {
            //   this.$nextTick().then(() => {
            //     this.$el.querySelector(".next").textContent = "Next";
            //   });
            // }
        },
        addRow() {
            // create new instance from side item component
            const item = document
                .querySelector(".content-page:last-of-type")
                .cloneNode(true);
            item.querySelectorAll("input").forEach(
                (input) => (input.value = "")
            );
            // get last inserted id
            let id = this.getItems[this.getItems.length - 1].id;
            id++;
            this.$store.dispatch("setNodeItems", {
                id: id,
                name: "",
            });
            window.scrollTo({
                top: 1000,
                behavior: "smooth",
            });
            this.$nextTick().then(() => {
                $("html , body").animate(
                    {
                        scrollTop: $("#content-" + id).offset().top,
                    },
                    "slow"
                );
            });
            // let id = item.querySelector(".show-modal").getAttribute("data-id");
            // id++;
            // item.querySelector(".show-modal").setAttribute("data-id", id);
            // const self = this;
            item.querySelector(".remove").setAttribute("data-id", id);
            item.querySelector(".remove").addEventListener(
                "click",
                function () {
                    self.removeRow(this, "cloned");
                }
            );
            // item.querySelector(".show-modal").addEventListener("click", function() {
            //   self.showModal(this, "cloned");
            // });
            // this.$store.dispatch("setNodeItems", {
            //   id: id,
            // });
            // this.$el.querySelector(".items").appendChild(item);
        },
        removeRow(e, type) {
            if (document.querySelector(".items").children.length == 1) {
                swal({
                    title: "There Must Be At Least One Side Item !!",
                    icon: "error",
                });
            } else {
                // if (type == "cloned") {
                //   e.parentElement.parentElement.remove();
                //   const id = e.dataset.id;
                //   const items = this.getItems.filter((item) => item.id != id);
                //   this.$store.dispatch("updateNodeItems", items);
                //   let sideItems = Array.from(this.getSideItems).filter(
                //     (item) => item.id != e.dataset.id
                //   );
                //   this.$store.dispatch("removeSideItem", sideItems);
                // } else {
                e.target.parentElement.parentElement.remove();
                const id = e.target.dataset.id;
                const items = this.getItems.filter((item) => item.id != id);
                this.$store.dispatch("updateNodeItems", items);
                let sideItems = Array.from(this.getSideItems).filter(
                    (item) => item.id != e.target.dataset.id
                );
                this.$store.dispatch("removeSideItem", sideItems);
                // }
            }
        },
        // showSideItemGrid(e) {
        //   this.$el.querySelector(".side-menu li.active").classList.remove("active");
        //   e.target.classList.add("active");
        //   this.$el
        //     .querySelector(`.details.active-tab`)
        //     .classList.remove("active-tab");
        //   this.$el
        //     .querySelector(`.details[data-index="${e.target.dataset.index}"]`)
        //     .classList.add("active-tab");
        // },
        // showModal(e, type) {
        //   let id = "#show_";
        //   let item_en;
        //   let item_ar;
        //   if (type !== "cloned") {
        //     id += e.target.dataset.id;
        //     item_en = e.target.parentElement.parentElement.querySelector(
        //       'input[name="item_en"]'
        //     ).value;
        //     item_ar = e.target.parentElement.parentElement.querySelector(
        //       'input[name="item_ar"]'
        //     ).value;
        //   } else {
        //     id += e.dataset.id;
        //     item_en = e.parentElement.parentElement.querySelector(
        //       'input[name="item_en"]'
        //     ).value;
        //     item_ar = e.parentElement.parentElement.querySelector(
        //       'input[name="item_ar"]'
        //     ).value;
        //   }
        //   if (!item_en || !item_ar) {
        //     swal({
        //       title: "Please Fill The Items First !!",
        //       icon: "error",
        //     });
        //   } else {
        //     document.querySelector(id).style.display = "block";
        //     document.querySelector(id).setAttribute("data-title_en", item_en);
        //     document.querySelector(id).setAttribute("data-title_ar", item_ar);
        //   }
        // },
        submit() {
            const loader = document.createElement("div");
            loader.textContent = "Upload Percentage:";
            const loaderPercentage = document.createElement("div");
            loader.appendChild(loaderPercentage);
            const { hasErrors } = this.getStepElements(this.page);
            if (!hasErrors) {
                swal({
                    title: "Please Wait While We Are Proccessing Your Request ...",
                    button: false,
                    closeOnClickOutside: false,
                    content: loader,
                });
                let form = new FormData();
                form.append("title_en", this.title_en);
                form.append("title_ar", this.title_ar);
                form.append("tags_en", this.tags_en);
                form.append("tags_ar", this.tags_ar);
                form.append("description_en", this.description_en);
                form.append("description_ar", this.description_ar);
                form.append("published", this.published);
                this.items.forEach((item) => {
                    // form.append(`items[][${item.id}]`, item.id);
                    //   // if (item.hasOwnProperty("sliderImages")) {
                    //   //   if (item.sliderImages.length == 1) {
                    //   //     form.append(`items[${item.id}][files][]`, item.sliderImages[0]);
                    //   //   } else {
                    //   //     for (let key in item.sliderImages) {
                    //   //       form.append(`items[${item.id}][files][]`, item.sliderImages[key]);
                    //   //     }
                    //   //   }
                    //   // }
                    form.append(
                        `items[${item.id}][content_ar]`,
                        item.content_ar
                    );
                    form.append(
                        `items[${item.id}][content_en]`,
                        item.content_en
                    );
                    form.append(`items[${item.id}][item_en]`, item.item_en);
                    form.append(`items[${item.id}][item_ar]`, item.item_ar);
                    //   // form.append(`items[${item.id}][video_link]`, item.videoLink);
                });

                let url;
                if (this.type == "main") {
                    url = route("sidmenuPage.store", ["main"]);
                } else if (this.type == "pstd") {
                    url = route("sidmenuPage.store", ["pstd"]);
                } else if (this.type == "std") {
                    url = route("sidmenuPage.store", ["std"]);
                } else {
                    url = route("sidmenuPage.store", ["ce"]);
                }
                Axios.post(url, form, {
                    onUploadProgress: (progressEvent) => {
                        var percentCompleted = Math.round(
                            (progressEvent.loaded * 100) / progressEvent.total
                        );
                        loaderPercentage.textContent = percentCompleted + "%";
                    },
                }).then((res) => {
                    if (res.data.msg == "success") {
                        swal({
                            title: "Data Was Successfully Uploaded",
                            icon: "success",
                        });
                        window.location.reload();
                    }
                });
            } else {
                swal({
                    title: "Please Fill All The Fields",
                    icon: "error",
                    closeOnClickOutside: false,
                });
            }
        },
    },
    computed: {
        getItems() {
            return this.$store.getters.getItems;
        },
        getSideItems() {
            return this.$store.getters.getSideItems;
        },
    },
};
</script>
<style lang="scss" scoped>
.page {
    transition: 0.5s;
    opacity: 1;
}
.none {
    display: none;
    transition: 0.5s;
    opacity: 0;
}
.control {
    display: flex;
    justify-content: space-between;
}
.active {
    @apply bg-blue-400 text-white;
}
.d-none {
    display: none;
}
.content-page {
    display: none;
    &.active-item {
        display: block;
    }
}

.list-complete-item {
    transition: all 1s;
}

.list-complete-enter,
.list-complete-leave-active {
    opacity: 0;
    height: 0px;
    margin-top: 0px;
    padding: 0px;
    border: solid 0px;
}
</style>
