<template>
  <div class="steps w-full">
    <ul>
      <li class="w-1/3" :ref="setItemRef">
        <div class="inner text-center rounded-full h-12 w-12 mx-auto">
          <span class="text-lg text-white">1</span>
        </div>
        <span class="text capitalize mt-3 block text-center"
          >fill the page data</span
        >
      </li>
      <li class="w-1/3" :ref="setItemRef">
        <div
          class="inner text-center bg-gray-500 rounded-full h-12 w-12 mx-auto"
        >
          <span class="text-xl text-white">2</span>
        </div>
        <span class="text capitalize mt-3 block text-center"
          >Add Side Menu Tabs</span
        >
      </li>
      <li class="w-1/3" :ref="setItemRef">
        <div
          class="inner text-center bg-gray-500 rounded-full h-12 w-12 mx-auto"
        >
          <span class="text-xl text-white">3</span>
        </div>
        <span class="text capitalize mt-3 block text-center"
          >Order The Tabs</span
        >
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  name: "steps",
  props: {
    currentTab: {
      type: Number,
      required: true,
    },
  },
  data() {
    return {
      steps: [],
    };
  },
  methods: {
    setActiveStep(page) {
      this.steps.forEach((step) => {
        step.classList.remove("active");
      });

      for (let index = 0; index < page; index++) {
        this.steps[index].classList.add("active");
      }
    },
    setItemRef(el) {
      if (!this.steps.includes(el)) {
        this.steps.push(el);
      }
    },
  },
  updated() {
    this.setActiveStep(this.currentTab);
  },
};
</script>
<style lang="scss" scoped>
.steps {
  ul {
    li {
      &.active {
        .inner {
          @apply bg-black transition-all;
        }
        &::before {
          @apply bg-black transition-all;
        }
      }
      @apply relative transition-all;
      z-index: 1;
      &::before {
        content: "";
        position: absolute;
        left: 50%;
        top: 24px;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 5px;
        @apply bg-gray-400 transition-all;
        z-index: -1;
      }
    }
    @apply flex justify-evenly;
    li:first-of-type {
      .inner {
        span {
          line-height: 2.8;
        }
      }
    }
    li:not(:first-of-type) {
      .inner {
        span {
          line-height: 2.5;
        }
      }
    }
  }
}
</style>
