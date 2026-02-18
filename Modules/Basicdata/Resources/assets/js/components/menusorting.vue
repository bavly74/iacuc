<template>
  <div class="sorting">
    <div class="custom-loader" v-if="loader">
      <div class="inner-loader"></div>
    </div>
    <template v-if="!loader">
      <strong class="text-red-600 font-bold mb-4 block"
        >Drag And Drop Items To Change Their Sorting</strong
      >
      <table class="table table-striped table-bordered cursor-move">
        <thead class="thead-light">
          <tr>
            <th class="text-center">Name English</th>
            <th class="text-center">Name Arabic</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <draggable v-model="items" tag="tbody" item-key="id">
          <template #item="{ element }">
            <transition-group tag="tr" name="list-complete">
              <td class="text-center list-complete-item" :key="element.id">
                {{ element.title_en || "N/A" }}
              </td>
              <td class="text-center list-complete-item" :key="element.id">
                {{ element.title_ar || "N/A" }}
              </td>
              <td class="text-center list-complete-item" :key="element.id">
                <i class="fa fa-th-list"></i>
              </td>
            </transition-group>
          </template>
        </draggable>
      </table>
      <button class="btn btn-success pull-right" @click="sendData">
        <i class="fa fa-save"></i> Save
      </button>
    </template>
  </div>
</template>
<script>
import draggable from "vuedraggable";
import Axios from "axios";
import swal from "sweetalert";
export default {
  name: "menusorting",
  components: {
    draggable,
  },
  data() {
    return {
      loader: true,
      items: this.elements,
    };
  },
  props: {
    elements: {
      required: true,
      type: Array,
    },
    url: {
      required: true,
    },
  },
  methods: {
    async sendData() {
      swal({
        title: "Please Wait",
        icon: "info",
        closeOnClickOutside: false,
      });
      try {
        const res = await Axios.post(this.url, {
          items: this.items,
        });
        if (res.data.msg == "success") {
          swal({
            title: "Data Was Successfully Updated",
            icon: "success",
          });
          window.location.reload();
        }
      } catch (error) {
        swal({
          title: "Please Try Again Later",
          icon: "error",
        });
      }
    },
  },
  mounted() {
    setTimeout(() => {
      this.loader = false;
    }, 500);
  },
};
</script>
<style lang="scss" scoped>
.custom-loader {
  .inner-loader {
    @apply rounded-full w-20 h-20 border-4 border-blue-800 z-50  animate-spin mx-auto;
    border-bottom-color: transparent;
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