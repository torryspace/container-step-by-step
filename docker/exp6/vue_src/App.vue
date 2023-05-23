<template>
  <div id="app">
    <DataTable />
  </div>
</template>

<script>
import DataTable from "./components/DataTable.vue";

export default {
  name: "App",
  components: {
    DataTable
  }
};
</script>

<style>
#app {
  text-align: center;
  margin-top: 60px;
}
</style>