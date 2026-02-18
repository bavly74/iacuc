<template>
  <div
    class="content-page mt-5 animate__animated animate__fadeInRight active-item border-b-2 pb-5"
    :id="`content-${id}`"
    :data-id="id"
  >
    <div class="flex justify-between">
      <div class="mb-5">
        <span class="text-xl mb-5 block">Tab:{{ id }}</span>
      </div>
      <div>
        <button
          class="btn btn-warning hide-show"
          @click="hideShowFunction"
          type="button"
          style="align-self: baseline"
        >
          Hide
        </button>
      </div>
    </div>
    <div class="row">
      <div class="form-group" v-if="locale.includes('en')">
        <label>Item (English)</label>
        <input
          type="text"
          name="item_en"
          class="form-control en"
          v-model="item_en"
        />
      </div>
      <div class="form-group" v-if="locale.includes('ar')">
        <label>Item (Arabic)</label>
        <input
          type="text"
          name="item_ar"
          class="form-control ar"
          v-model="item_ar"
        />
      </div>
    </div>
    <div class="row content">
      <div class="form-group" v-if="locale.includes('en')">
        <label>Content (English)</label>
        <textarea class="ckeditor" name="content_en"></textarea>
      </div>
      <div class="form-group" v-if="locale.includes('ar')">
        <label>Content (Arabic)</label>
        <textarea class="ckeditor" name="content_ar"></textarea>
      </div>
    </div>
    <div class="buttons">
      <!-- <button
              class="btn show-modal btn-success p-2 bg-green-400"
              type="button"
              data-id="0"
              @click="showModal($event, 'not')"
            >
              Show Content <i class="fa fa-eye"></i>
            </button> -->
      <button
        class="btn btn-danger p-2 bg-red-600 remove pointer-events-auto"
        @click="removeRow($event)"
        type="button"
        :data-id="id"
      >
        Remove This Item <i class="fa fa-times pointer-events-none"></i>
      </button>
    </div>
  </div>
</template>
<script>
import swal from "sweetalert";
const $ = require("jquery");
export default {
  name: "contentItem",
  props: {
    id: {
      type: Number,
      required: true,
    },
    locale: {
      type: Array,
      required: true
    }
  },
  data() {
    return {
      item_en: "",
      item_ar: "",
      content_en: "",
      content_ar: "",
      visiblity: true,
    };
  },
  methods: {
    removeRow(e) {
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
        const id = +e.target.dataset.id;
        // const items = this.getItems.filter((item) => item.id != id);
        // this.$store.dispatch("updateNodeItems", items);
        let sideItems = Array.from(this.getItems).filter(
          (item) => item.id != e.target.dataset.id
        );
        this.$store.dispatch("updateNodeItems", sideItems);
        // }
      }
    },
    hideShowFunction() {
      this.$el.classList.toggle("is-hidden");

      if (this.$el.classList.contains("is-hidden")) {
        this.$el.querySelector(".hide-show").textContent = "Show";
        this.$el.querySelector(".buttons").style.display = "none";
        this.$el.querySelector(".content").style.display = "none";
      } else {
        this.$el.querySelector(".hide-show").textContent = "Hide";
        this.$el.querySelector(".buttons").style.display = "block";
        this.$el.querySelector(".content").style.display = "block";
      }
    },
  },
  mounted() {
    if (this.id !== 1) {
      this.$el.querySelectorAll(".ckeditor").forEach((editor) => {
        CKEDITOR.replace(editor);
        });
    }
  },
  computed: {
    getItems() {
      return this.$store.getters.getItems;
    },
  },
};
</script>
