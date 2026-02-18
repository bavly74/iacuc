import { createStore } from "vuex";

const store = createStore({
  state: {
    items: [{ id: 1 }],
    sideItems: [],
    values: [],
  },
  getters: {
    getItems(state) {
      return state.items;
    },
    getSideItems({ sideItems }) {
      return sideItems;
    },
  },
  mutations: {
    setItems(state, data) {
      state.items.push(data);
    },
    removeItems(state, data) {
      state.items = data;
    },
    setSideItems({ sideItems }, data) {
      sideItems.push(data);
    },
    removeSideItems(state, data) {
      state.sideItems = data;
    },
    setItemsToEmpty({ items }) {
      items = [];
    },
  },
  actions: {
    setNodeItems({ commit }, data) {
      commit("setItems", data);
    },
    updateNodeItems({ commit }, data) {
      commit("removeItems", data);
    },
    updateSideItems({ commit }, data) {
      commit("setSideItems", data);
    },
    removeSideItem({ commit }, data) {
      commit("removeSideItems", data);
    },
    emptyItemsState({ commit }) {
      commit("setItemsToEmpty");
    },
  },
});

export default store;