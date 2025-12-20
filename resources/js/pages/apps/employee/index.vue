<script setup>
import { h, onMounted, ref } from 'vue'

const employees = ref([])
const selectedEmployee = ref(null)
const isDetailsVisible = ref(false)
const isEditMode = ref(false)
const editId = ref(null)


// Add Employee form state
const showAddForm = ref(false)
const addForm = ref({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    dob: '',
    role: '',
    image: '',
    status: true,
})
// Edit Employee handler
const editEmployee = (item) => {
    addForm.value = { ...item }
    editId.value = item.id
    isEditMode.value = true
    showAddForm.value = true
}


const fetchEmployees = async () => {
    try {
        const response = await fetch('/employees-data')
        employees.value = await response.json()
    } catch (error) {
        console.error('Error fetching employees:', error)
    }
}

const showDetails = async (id) => {
    try {
        const response = await fetch(`/employee-data/${id}`)
        if (response.ok) {
            selectedEmployee.value = await response.json()
            isDetailsVisible.value = true
        }
    } catch (error) {
        console.error('Error fetching employee details:', error)
    }
}

// Add Employee handlers
const openAddForm = () => {
    addForm.value = {
        first_name: '',
        last_name: '',
        email: '',
        phone: '',
        dob: '',
        role: '',
        image: '',
        status: true,
    }
    showAddForm.value = true
}
const cancelAddForm = () => {
    showAddForm.value = false
}

// Handle image file input and convert to base64
const handleImageUpload = (event) => {
    const file = event.target.files[0]
    if (!file) return
    const reader = new FileReader()
    reader.onload = e => {
        addForm.value.image = e.target.result
    }
    reader.readAsDataURL(file)
}

// Submit Add/Edit Employee form
const submitAddForm = async () => {
    try {
        const payload = { ...addForm.value }
        payload.phone = Number(payload.phone)
        payload.status = payload.status ? 1 : 0

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content')

        const url = isEditMode.value
            ? `/employees-data/${editId.value}`
            : '/employees-data'

        const method = isEditMode.value ? 'PUT' : 'POST'

        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        })

        if (response.ok) {
            showAddForm.value = false
            isEditMode.value = false
            editId.value = null
            fetchEmployees()
        }
    } catch (error) {
        console.error(error)
    }
}
// Delete Employee handler
const deleteEmployee = async (id) => {
    if (!confirm('Are you sure you want to delete this employee?')) return

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute('content')

    await fetch(`/employees-data/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
        },
    })

    fetchEmployees()
}


onMounted(() => {
    fetchEmployees()
})

// Update headers: remove ID, add Phone, DOB, Image
const headers = [
    { title: 'First Name', key: 'first_name' },
    { title: 'Last Name', key: 'last_name' },
    { title: 'Email', key: 'email' },
    { title: 'Phone', key: 'phone' },
    { title: 'DOB', key: 'dob' },
    { title: 'Image', key: 'image', sortable: false },
    { title: 'Role', key: 'role' },
    { title: 'Actions', key: 'actions', sortable: false },
]

// Format date as dd/mm/yy
function formatDob(dateStr) {
    if (!dateStr) return ''
    const d = new Date(dateStr)
    if (isNaN(d)) return dateStr
    const day = String(d.getDate()).padStart(2, '0')
    const month = String(d.getMonth() + 1).padStart(2, '0')
    const year = String(d.getFullYear()).slice(-2)
    return `${day}/${month}/${year}`
}
</script>

<template>
    <h1 class="mb-6">Employee Management</h1>
    <VRow>
        <VCol cols="12">
            <VCard title="Employee List">
                <VCardText>
                    <!-- Add Employee Button -->
                    <div class="mb-4">
                        <VBtn color="success" @click="openAddForm">
                            Add Employee
                        </VBtn>
                    </div>

                    <!-- Add Employee Form -->
                    <div v-if="showAddForm">
                        <VForm @submit.prevent="submitAddForm">
                            <VRow>
                                <VCol cols="12" md="6">
                                    <VTextField label="First Name" v-model="addForm.first_name" required />
                                </VCol>
                                <VCol cols="12" md="6">
                                    <VTextField label="Last Name" v-model="addForm.last_name" required />
                                </VCol>
                                <VCol cols="12" md="6">
                                    <VTextField label="Email" v-model="addForm.email" required />
                                </VCol>
                                <VCol cols="12" md="6">
                                    <VTextField label="Phone" v-model="addForm.phone" type="tel" required />
                                </VCol>
                                <VCol cols="12" md="6">
                                    <VTextField label="Role" v-model="addForm.role" required />
                                </VCol>
                                <VCol cols="12" md="6">
                                    <VTextField label="Date of Birth" v-model="addForm.dob" type="date" />
                                </VCol>
                                <!-- <VCol cols="12" md="6">
                  <VSwitch
                    label="Active Status"
                    v-model="addForm.status"
                    :true-value="true"
                    :false-value="false"
                  />
                </VCol> -->
                                <VCol cols="12" md="6">
                                    <VFileInput label="Image" accept="image/*" @change="handleImageUpload" />
                                    <div v-if="addForm.image" class="mt-2">
                                        <img :src="addForm.image" alt="Preview"
                                            style="max-width:80px; border-radius:6px;">
                                    </div>
                                </VCol>
                            </VRow>
                            <div class="mt-4">
                                <VBtn color="primary" type="submit">Submit</VBtn>
                                <VBtn color="secondary" variant="tonal" class="ml-2" @click="cancelAddForm">Cancel
                                </VBtn>
                            </div>
                        </VForm>
                    </div>

                    <!-- Employee Table -->
                    <VDataTable v-else :headers="headers" :items="employees" item-value="id" class="text-no-wrap">
                        <!-- Add image cell rendering -->
                        <template #item.image="{ item }">
                            <div v-if="item.image">
                                <img :src="item.image" alt="Employee Image" style="max-width:50px; border-radius:4px;">
                            </div>
                        </template>
                        <template #item.dob="{ item }">
                            {{ formatDob(item.dob) }}
                        </template>
                        <template #item.actions="{ item }">
                            <VBtn size="small" color="info" variant="tonal" @click="showDetails(item.id)">
                                View
                            </VBtn>

                            <VBtn size="small" color="primary" variant="tonal" class="ml-2" @click="editEmployee(item)">
                                Edit
                            </VBtn>

                            <VBtn size="small" color="error" variant="tonal" class="ml-2"
                                @click="deleteEmployee(item.id)">
                                Delete
                            </VBtn>
                        </template>


                    </VDataTable>
                </VCardText>
            </VCard>
        </VCol>

        <!-- Details Dialog -->
        <VDialog v-model="isDetailsVisible" max-width="600">
            <VCard title="Employee Details">
                <VCardText v-if="selectedEmployee">
                    <div>
                        <h3 class="mb-4">Details for {{ selectedEmployee.first_name }} {{ selectedEmployee.last_name }}
                        </h3>
                        <VList lines="one">
                            <VListItem>
                                <template #prepend>
                                    <VIcon icon="tabler-hash" />
                                </template>
                                <VListItemTitle>UUID</VListItemTitle>
                                <VListItemSubtitle>{{ selectedEmployee.uuid }}</VListItemSubtitle>
                            </VListItem>
                            <VListItem>
                                <template #prepend>
                                    <VIcon icon="tabler-mail" />
                                </template>
                                <VListItemTitle>Email</VListItemTitle>
                                <VListItemSubtitle>{{ selectedEmployee.email }}</VListItemSubtitle>
                            </VListItem>
                            <VListItem>
                                <template #prepend>
                                    <VIcon icon="tabler-phone" />
                                </template>
                                <VListItemTitle>Phone</VListItemTitle>
                                <VListItemSubtitle>{{ selectedEmployee.phone }}</VListItemSubtitle>
                            </VListItem>
                            <VListItem>
                                <template #prepend>
                                    <VIcon icon="tabler-calendar" />
                                </template>
                                <VListItemTitle>Date of Birth</VListItemTitle>
                                <VListItemSubtitle>{{ selectedEmployee.dob }}</VListItemSubtitle>
                            </VListItem>
                            <VListItem>
                                <template #prepend>
                                    <VIcon icon="tabler-user-circle" />
                                </template>
                                <VListItemTitle>Role</VListItemTitle>
                                <VListItemSubtitle>{{ selectedEmployee.role }}</VListItemSubtitle>
                            </VListItem>
                            <VListItem>
                                <template #prepend>
                                    <VIcon icon="tabler-circle-check" />
                                </template>
                                <VListItemTitle>Status</VListItemTitle>
                                <VListItemSubtitle>{{ selectedEmployee.status ? 'Active' : 'Inactive' }}
                                </VListItemSubtitle>
                            </VListItem>
                            <VListItem v-if="selectedEmployee.image">
                                <template #prepend>
                                    <VIcon icon="tabler-image" />
                                </template>
                                <VListItemTitle>Image</VListItemTitle>
                                <div class="mt-2">
                                    <img :src="selectedEmployee.image" alt="Employee Image"
                                        style="max-width:100px; border-radius: 8px;">
                                </div>
                            </VListItem>
                        </VList>
                    </div>
                </VCardText>
                <VCardActions>
                    <VSpacer />
                    <VBtn color="secondary" variant="tonal" @click="isDetailsVisible = false">
                        Close
                    </VBtn>
                </VCardActions>
            </VCard>
        </VDialog>
    </VRow>
</template>
