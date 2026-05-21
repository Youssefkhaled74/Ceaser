<template>
    <a :href="field.url" target="_blank" class="btn btn-primary">
        Go to Custom Page
    </a>
</template>

<script>
export default {
    props: ['field']
}
</script>

