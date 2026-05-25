<script setup>
import { ref, watch } from 'vue'
import { createProducto, updateProducto } from '../services/productoService'

// Recibe datos si vamos a editar
const props = defineProps({
  productoEdit: {
    type: Object,
    default: null
  }
})

// Avisa a la tabla cuando se guarda algo para que se actualice
const emit = defineEmits(['guardado', 'cancelar'])

const formulario = ref({
  nombre: '',
  descripcion: '',
  precio: '',
  stock: ''
})

const mensaje = ref('')
const errorMsg = ref('')

// 1. PRIMERO definimos la función limpiarFormulario
const limpiarFormulario = () => {
  formulario.value = { nombre: '', descripcion: '', precio: '', stock: '' }
  emit('cancelar')
}

// 2. DESPUÉS usamos el watch, ahora sí ya conoce a limpiarFormulario
watch(() => props.productoEdit, (nuevoProducto) => {
  if (nuevoProducto) {
    formulario.value = { ...nuevoProducto }
  } else {
    limpiarFormulario()
  }
}, { immediate: true })

const guardar = async () => {
  mensaje.value = ''
  errorMsg.value = ''
  try {
    if (formulario.value.id) {
      // Modo Edición
      await updateProducto(formulario.value.id, formulario.value)
      mensaje.value = 'Producto actualizado con éxito.'
    } else {
      // Modo Creación
      await createProducto(formulario.value)
      mensaje.value = 'Producto creado con éxito.'
    }
    emit('guardado') // Recarga la tabla
    limpiarFormulario()
    
    // Oculta el mensaje de éxito después de 3 segundos
    setTimeout(() => { mensaje.value = '' }, 3000)
  } catch (error) {
    errorMsg.value = 'Hubo un error al guardar. Verifica los datos.'
    console.error(error)
  }
}
</script>

<template>
  <div style="margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
    <h3>{{ formulario.id ? 'Editar Producto' : 'Registrar Nuevo Producto' }}</h3>
    
    <div v-if="mensaje" style="color: green; font-weight: bold; margin-bottom: 10px;">{{ mensaje }}</div>
    <div v-if="errorMsg" style="color: red; font-weight: bold; margin-bottom: 10px;">{{ errorMsg }}</div>

    <form @submit.prevent="guardar">
      <div style="margin-bottom: 10px;">
        <label>Nombre: </label>
        <input v-model="formulario.nombre" required placeholder="Ej. Router MikroTik" />
      </div>
      <div style="margin-bottom: 10px;">
        <label>Descripción: </label>
        <input v-model="formulario.descripcion" style="width: 300px;" />
      </div>
      <div style="margin-bottom: 10px;">
        <label>Precio: $</label>
        <input type="number" step="0.01" v-model="formulario.precio" required />
      </div>
      <div style="margin-bottom: 10px;">
        <label>Stock: </label>
        <input type="number" v-model="formulario.stock" required />
      </div>
      <button type="submit" style="background-color: #4CAF50; color: white; padding: 5px 10px;">
        {{ formulario.id ? 'Actualizar Producto' : 'Guardar Producto' }}
      </button>
      <button type="button" @click="limpiarFormulario" v-if="formulario.id" style="margin-left: 10px;">
        Cancelar
      </button>
    </form>
  </div>
</template>