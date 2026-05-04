<template></template>
<script>
await api.post("/books", data);

window.dispatchEvent(new Event("dashboard-updated"));
</script>
