<template>
  <div
    class="side-widgets w-1/5 bg-white align-self p-5 border-r-2 rounded-tl-md rounded-bl-md"
  >
    <ul>
      <li
        v-for="(widget, index) in widgets"
        :key="widget.id"
        :data-index="index"
        class="py-2 pl-3 capitalize mb-2 cursor-pointer text-gray-400 border-b-2"
        @click="showActiveWidgets(index)"
        :class="[index == 0 ? 'active-bar' : '']"
        ref="list"
      >
        <i class="fa fa-cube mr-2"></i>{{ widget.name }}
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  name: "sideWidgets",
  props: {
    widgets: {
      type: Array,
      required: true,
    },
  },
  methods: {
    showActiveWidgets(index) {
      // remove active-bar from active class

      this.$el.querySelector("li.active-bar").classList.remove("active-bar");

      // add active-bar class on the active widget
      this.$refs.list[index].classList.add("active-bar");

      this.$emit("side-widget:updated", index);
    },
  },
};
</script>
<style lang="scss" scoped>
.align-self {
  align-self: baseline;
}
.active-bar {
  @apply bg-gray-400 text-white;
}
</style>
