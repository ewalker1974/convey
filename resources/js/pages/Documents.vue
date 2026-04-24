<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Document {
    id: number;
    filename: string;
    url: string;
    created_at: string;
    updated_at: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginatedDocuments {
    data: Document[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
}

defineProps<{
    documents: PaginatedDocuments;
}>();

const showModal = ref(false);
const selectedFile = ref<File | null>(null);
const uploading = ref(false);
const uploadProgress = ref(0);
const dragOver = ref(false);
const uploadError = ref('');
const allowedTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
const allowedExtensions = ['.pdf', '.docx'];
const maxFileSize = 10 * 1024 * 1024; // 10 MB

function validateFile(file: File): string | null {
    const ext = file.name.substring(file.name.lastIndexOf('.')).toLowerCase();
    if (!allowedTypes.includes(file.type) && !allowedExtensions.includes(ext)) {
        return 'Only PDF and DOCX files are allowed.';
    }
    if (file.size > maxFileSize) {
        return 'File size must not exceed 10 MB.';
    }
    return null;
}

function deleteDocument(id: number) {
    if (confirm('Are you sure you want to delete this document?')) {
        router.delete(`/documents/${id}`);
    }
}

function goToPage(url: string | null) {
    if (url) {
        router.get(url);
    }
}

function openUploadModal() {
    selectedFile.value = null;
    uploading.value = false;
    uploadProgress.value = 0;
    uploadError.value = '';
    showModal.value = true;
}

function closeModal() {
    if (!uploading.value) {
        showModal.value = false;
    }
}

function onFileSelected(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files.length > 0) {
        const error = validateFile(input.files[0]);
        if (error) {
            uploadError.value = error;
            return;
        }
        selectedFile.value = input.files[0];
        uploadError.value = '';
        startUpload();
    }
}

function onDragOver(event: DragEvent) {
    event.preventDefault();
    dragOver.value = true;
}

function onDragLeave() {
    dragOver.value = false;
}

function onDrop(event: DragEvent) {
    event.preventDefault();
    dragOver.value = false;
    if (event.dataTransfer?.files && event.dataTransfer.files.length > 0) {
        const error = validateFile(event.dataTransfer.files[0]);
        if (error) {
            uploadError.value = error;
            return;
        }
        selectedFile.value = event.dataTransfer.files[0];
        uploadError.value = '';
        startUpload();
    }
}

function startUpload() {
    if (!selectedFile.value) return;

    uploading.value = true;
    uploadProgress.value = 0;
    uploadError.value = '';

    const formData = new FormData();
    formData.append('file', selectedFile.value);

    const xhr = new XMLHttpRequest();

    xhr.upload.addEventListener('progress', (event) => {
        if (event.lengthComputable) {
            uploadProgress.value = Math.round((event.loaded / event.total) * 100);
        }
    });

    xhr.addEventListener('load', () => {
        uploading.value = false;
        if (xhr.status === 201) {
            showModal.value = false;
            router.reload();
        } else {
            uploadError.value = 'Upload failed. Please try again.';
        }
    });

    xhr.addEventListener('error', () => {
        uploading.value = false;
        uploadError.value = 'Upload failed. Please try again.';
    });

    xhr.open('POST', '/documents');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (csrfToken) {
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
    }
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.send(formData);
}
</script>

<template>
    <Head title="Documents" />

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Documents</h1>
            <button class="btn btn-primary" @click="openUploadModal">
                <i class="fa fa-upload me-2"></i>Upload Document
            </button>
        </div>

        <table class="table table-striped table-bordered">
            <thead style="background-color: #008080; color: white;">
                <tr>
                    <th>ID</th>
                    <th>Filename</th>
                    <th>Date/Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="documents.data.length === 0">
                    <td colspan="4" class="text-center">No documents found.</td>
                </tr>
                <tr v-for="doc in documents.data" :key="doc.id">
                    <td>{{ doc.id }}</td>
                    <td>
                        <a :href="`/documents/${doc.id}/download`">{{ doc.filename }}</a>
                    </td>
                    <td>{{ new Date(Math.max(new Date(doc.created_at).getTime(), new Date(doc.updated_at).getTime())).toLocaleString('de-DE', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' }) }}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" @click="deleteDocument(doc.id)" title="Delete">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <nav v-if="documents.last_page > 1" aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <li
                    v-for="(link, index) in documents.links"
                    :key="index"
                    class="page-item"
                    :class="{ active: link.active, disabled: !link.url }"
                >
                    <a
                        class="page-link"
                        href="#"
                        v-html="link.label"
                        @click.prevent="goToPage(link.url)"
                    />
                </li>
            </ul>
        </nav>

        <!-- Upload Modal -->
        <div v-if="showModal" class="modal-backdrop fade show" @click="closeModal"></div>
        <div v-if="showModal" class="modal fade show d-block" tabindex="-1" @click.self="closeModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #008080; color: white;">
                        <h5 class="modal-title">Upload Document</h5>
                        <button type="button" class="btn-close btn-close-white" @click="closeModal" :disabled="uploading"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Drop zone / file select -->
                        <div
                            v-if="!uploading && !selectedFile"
                            class="drop-zone"
                            :class="{ 'drop-zone-active': dragOver }"
                            @dragover="onDragOver"
                            @dragleave="onDragLeave"
                            @drop="onDrop"
                        >
                            <i class="fa fa-cloud-upload-alt fa-3x mb-3 text-muted"></i>
                            <p class="mb-2">Drag and drop a file here</p>
                            <p class="text-muted mb-3">or</p>
                            <label class="btn btn-outline-primary">
                                Select File
                                <input type="file" class="d-none" accept=".pdf,.docx" @change="onFileSelected" />
                            </label>
                        </div>

                        <!-- Upload progress -->
                        <div v-if="uploading || selectedFile" class="text-center">
                            <p class="mb-2">
                                <i class="fa fa-file me-2"></i>{{ selectedFile?.name }}
                            </p>
                            <div class="progress mb-3" style="height: 25px;">
                                <div
                                    class="progress-bar progress-bar-striped progress-bar-animated"
                                    role="progressbar"
                                    :style="{ width: uploadProgress + '%' }"
                                    :aria-valuenow="uploadProgress"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                >
                                    {{ uploadProgress }}%
                                </div>
                            </div>
                            <p v-if="uploading" class="text-muted">Uploading...</p>
                            <p v-if="!uploading && uploadProgress === 100" class="text-success">
                                <i class="fa fa-check-circle me-1"></i>Upload complete!
                            </p>
                        </div>

                        <!-- Error -->
                        <div v-if="uploadError" class="alert alert-danger mt-3 mb-0">
                            {{ uploadError }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
@import url('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');

thead th {
    background-color: #008080 !important;
    color: white !important;
}

.drop-zone {
    border: 2px dashed #ccc;
    border-radius: 10px;
    padding: 40px 20px;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.3s, background-color 0.3s;
}

.drop-zone:hover,
.drop-zone-active {
    border-color: #008080;
    background-color: #f0fafa;
}
</style>
