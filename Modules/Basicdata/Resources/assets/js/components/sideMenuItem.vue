<template>
  <div class="tw-modal" :id="`show_${id}`" style="display: none">
    <div class="content mt-32">
      <div class="modal-header bg-white w-8/12 mx-auto flex justify-between">
        <h5 class="modal-title" id="exampleModalLabel">Add Content</h5>
      </div>
      <div class="modal-body bg-white w-8/12 mx-auto">
        <div class="flex" v-if="widgetSelection">
          <div class="widget-selector text-center w-full mx-auto">
            <h2 class="text-xl capitalize">choose widgets</h2>
            <div class="flex justify-center content-center mt-2 items-center">
              <select class="w-2/6 form-select mr-2" v-model="widgetOne">
                <option value="" selected>Choose One</option>
                <option value="video widget">video</option>
                <option value="slider widget">slider</option>
                <option value="empty">empty</option>
              </select>
              <select class="w-2/6 form-select ml-2" v-model="WidgetTwo">
                <option value="text widget" selected>text</option>
              </select>
            </div>
            <button
              class="p-2 bg-green-400 mt-2 rounded-sm hover:opacity-80 text-white"
              @click="viewGridContent"
              type="button"
            >
              Choose <i class="fa fa-check"></i>
            </button>
          </div>
        </div>
        <div class="return-to-widget-selection" v-if="!widgetSelection">
          <button
            class="btn btn-warning"
            @click="returnToWidgetSelection"
            type="button"
          >
            Return To Widget Selection
          </button>
        </div>
        <div class="content flex justify-between w-full mt-5" v-if="isVisible">
          <side-widgets
            :widgets="widgets"
            @side-widget:updated="updateWidgetVisiblity"
          />
          <div
            class="grid_one p-5 bg-white w-4/5 overflow-y-auto max-h-96"
            ref="grid"
          >
            <div data-index="1" class="tab animate_animated animate__fadeInUp">
              <div class="form-group">
                <label>Content</label>
                <textarea
                  name="content_en"
                  rows="10"
                  class="form-control ckeditor"
                ></textarea>
              </div>
              <div class="form-group">
                <label>Content (Arabic)</label>
                <textarea
                  name="content_ar"
                  rows="10"
                  class="form-control ckeditor"
                ></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-white w-8/12 mx-auto">
        <button type="button" class="btn btn-secondary" @click="close">
          Close
        </button>
        <button
          type="button"
          class="btn btn-primary"
          @click="saveChanges"
          v-if="isVisible"
          :data-id="id"
        >
          Save changes
        </button>
      </div>
    </div>
  </div>
</template>
<script>
const $ = require("jquery");
import swal from "sweetalert";
import sideWidgets from "./sideWidgets";
export default {
  name: "sideMenuItem",
  props: ["id"],
  components: {
    sideWidgets,
  },
  data() {
    return {
      widgetOne: "",
      WidgetTwo: "text widget",
      widgets: [{ id: Math.random() * 2, name: "text widget" }],
      isVisible: false,
      widgetSelection: true,
      parentDiv: null,
      item_en: "",
      item_ar: "",
      show: false,
    };
  },
  methods: {
    viewGridContent() {
      this.widgets = [{ id: Math.random() * 2, name: "text widget" }];
      if (!this.widgetOne) {
        this.isVisible = false;
        this.parentDiv = null;
        swal({
          title: "Please Choose At Least One Widget",
          icon: "info",
        });
      } else {
        this.isVisible = true;
        this.widgetSelection = false;
        // step [1] create div

        const div = document.createElement("div");

        div.setAttribute("data-index", 0);

        div.className = "tab active-panel animate_animated animate__fadeInUp";

        // create header

        const header = document.createElement("h4");

        header.className = "capitalize text-center my-3";

        if (this.widgetOne == "video widget") {
          // step [2] create video text input

          const input = document.createElement("input");

          input.setAttribute("type", "url");

          input.setAttribute("name", "videos[]");

          input.className = "form-input w-3/4 block mx-auto my-3";

          input.style.padding = "10px 5px";

          input.setAttribute("placeholder", "Video Link");

          header.textContent = "Add Video Link";

          div.appendChild(header);

          div.appendChild(input);

          this.widgets.unshift({
            id: Math.random() * 2,
            name: "video widget",
          });
        } else if (this.widgetOne == "slider widget") {
          // step [2] create slider dropzone

          const dropzoneDiv = document.createElement("div");

          dropzoneDiv.className = "dropzone my-5";

          header.textContent =
            "Drag and Drop Slider Image(s) Or Upload Them Separately";
          div.appendChild(header);

          div.appendChild(dropzoneDiv);

          this.widgets.unshift({
            id: Math.random() * 2,
            name: "Slider widget",
          });

          this.$nextTick().then(() => {
            $(dropzoneDiv).imageUploader();
          });
        } else {
          this.$nextTick().then(() => {
            this.$el.querySelector(".tab").classList.add("active-panel");
          });
        }
        this.$nextTick().then(() => {
          if (this.$refs.grid.children.length > 1) {
            const [firstChild, ,] = this.$refs.grid.children;
            firstChild.remove();
          }
          if (this.widgetOne != "empty") {
            this.parentDiv = div;
            this.$refs.grid.prepend(div);
          }
          $(".ckeditor").ckeditor();
        });
      }
    },
    returnToWidgetSelection() {
      swal({
        title:
          "Please Note That You Will Lose Your Previous Progress Are You Sure You Want To Do This Action ?",
        icon: "info",
        buttons: ["Cancel", "Yes"],
      }).then((value) => {
        if (value) {
          this.widgetSelection = true;
          this.isVisible = false;
        }
      });
    },
    updateWidgetVisiblity(value) {
      const nodes = [];
      if (this.parentDiv != null) {
        this.parentDiv.className = "tab animate_animated animate__fadeInUp";
        nodes.push(
          this.parentDiv,
          this.$el.querySelector(`.tab[data-index="1"]`)
        );
        if (value == 0) {
          nodes[0].className =
            "tab active-panel animate_animated animate__fadeInUp";
          this.$el
            .querySelector(`.tab[data-index="1"]`)
            .classList.remove("active-panel");
        } else {
          nodes[0].className = "tab";
          this.$el
            .querySelector(`.tab[data-index="1"]`)
            .classList.add("active-panel");
        }
      }
    },
    close() {
      this.$el.style.display = "none";
    },
    saveChanges(e) {
      let hasErrors = false;
      this.$el.querySelectorAll(".grid_one input").forEach((input) => {
        if (!input.value) {
          hasErrors = true;
        }
      });
      const elements = $(".grid_one .ckeditor ~ div iframe")
        .contents()
        .find("body");
      Array.from(elements).forEach((el) => {
        if ($(el).text() == "") {
          hasErrors = true;
        }
      });

      if (hasErrors) {
        swal({
          title: "Please Fill The Fields",
          icon: "error",
        });
      } else {
        const hasElement = Array.from(this.getSideItems).filter(
          (item) => item.id == e.target.dataset.id
        );
        if (hasElement.length == 0) {
          let images = [];
          if (
            this.$el.querySelectorAll('.grid_one input[type="file"]').length ==
            1
          ) {
            const files = this.$el.querySelector('.grid_one input[type="file"]')
              .files;
            for (let i = 0; i < files.length; i++) {
              images = files[i];
            }
          }

          this.$store.dispatch("updateSideItems", {
            id: +e.target.dataset.id,
            videoLink:
              this.$el.querySelectorAll('.grid_one input[type="url"]').length ==
              1
                ? this.$el.querySelector('.grid_one input[type="url"]').value
                : "",
            sliderImages:
              this.$el.querySelectorAll('.grid_one input[type="file"]')
                .length == 1
                ? this.$el.querySelector('.grid_one input[type="file"]').files
                : [],
            content_en: this.$el
              .querySelector("#cke_content_en iframe")
              .contentWindow.document.querySelector("body").innerHTML,
            content_ar: this.$el
              .querySelector("#cke_content_ar iframe")
              .contentWindow.document.querySelector("body").innerHTML,
            item_ar: this.$el.getAttribute("data-title_en"),
            item_en: this.$el.getAttribute("data-title_ar"),
          });
          this.$el.style.display = "none";
        } else {
          let items = Array.from(this.getSideItems).filter(
            (item) => item.id != e.target.dataset.id
          );
          this.$store.dispatch("removeSideItem", items);
          let images = [];
          if (
            this.$el.querySelectorAll('.grid_one input[type="file"]').length ==
            1
          ) {
            const files = this.$el.querySelector('.grid_one input[type="file"]')
              .files;
            for (let i = 0; i < files.length; i++) {
              images = files[i];
            }
          }

          this.$store.dispatch("updateSideItems", {
            id: +e.target.dataset.id,
            videoLink:
              this.$el.querySelectorAll('.grid_one input[type="url"]').length ==
              1
                ? this.$el.querySelector('.grid_one input[type="url"]').value
                : "",
            sliderImages:
              this.$el.querySelectorAll('.grid_one input[type="file"]')
                .length == 1
                ? this.$el.querySelector('.grid_one input[type="file"]').files
                : [],
            content_en: this.$el
              .querySelector("#cke_content_en iframe")
              .contentWindow.document.querySelector("body").innerHTML,
            content_ar: this.$el
              .querySelector("#cke_content_ar iframe")
              .contentWindow.document.querySelector("body").innerHTML,
            item_en: this.$el.getAttribute("data-title_en"),
            item_ar: this.$el.getAttribute("data-title_ar"),
          });
          this.$el.style.display = "none";
        }
      }
    },
  },
  computed: {
    getSideItems() {
      return this.$store.getters.getSideItems;
    },
  },
};
</script>
<style lang="scss">
.tab {
  display: none;
  transition: 0.5s;
  opacity: 0;
  &.active-panel {
    display: block;
    transition: 0.5s;
    opacity: 1;
  }
}
.tw-modal {
  z-index: 9999;
  background-color: rgba(0, 0, 0, 0.5);
  @apply inset-0 w-full h-full fixed  block;
}
</style>
