<template>
  <div class="media-zone-upload">
    <!-- Label -->
    <slot name="label">
      <label v-if="label" :for="inputId" class="form-label fw-semibold mb-2">
        {{ label }}
        <span v-if="maxFiles" class="text-muted fw-normal small ms-1">(max {{ maxFiles }} files)</span>
      </label>
    </slot>

    <!-- File Input -->
    <slot name="input">
      <div class="mb-3">
        <input
            type="file"
            ref="mediaInput"
            :id="inputId"
            :name="zone"
            class="form-control"
            :class="{'is-invalid': inputError}"
            :multiple="multiple"
            :accept="accept"
            :disabled="maxFiles && files.length >= maxFiles"
            @change="uploadMedia">

        <!-- Error Message -->
        <div v-if="inputError" class="invalid-feedback d-block">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1"
               viewBox="0 0 16 16">
            <path
                d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
          </svg>
          {{ inputError }}
        </div>

        <!-- Helper Text -->
        <div v-else-if="helperText" class="form-text">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1"
               viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
            <path
                d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
          </svg>
          {{ helperText }}
        </div>
      </div>
    </slot>

    <!-- Preview Area -->
    <slot name="preview">
      <div v-if="files.length" class="media-preview-container">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-3">
            <h6 class="card-subtitle mb-3 text-muted fw-semibold small">
              Uploaded Files ({{ files.length }})
            </h6>

            <div class="media-files-list">
              <div
                  v-for="file in files"
                  :key="file.id"
                  class="media-file-item rounded-3 p-3 mb-2 border"
                  :class="{
                                    'border-success bg-success-subtle': file.url && !file.progress,
                                    'border-danger bg-danger-subtle': file.error,
                                    'border-primary bg-primary-subtle': file.progress && !file.error
                                }">

                <div class="d-flex align-items-center gap-3">
                  <!-- Loading State -->
                  <div v-if="file.progress !== null && file.progress < 100" class="flex-shrink-0">
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                      <span class="visually-hidden">Uploading...</span>
                    </div>
                  </div>

                  <!-- Image Preview -->
                  <div
                      v-else-if="isImage(file)"
                      class="img-preview flex-shrink-0 rounded-2 shadow-sm"
                      :style="{backgroundImage: `url(${file.url})`}"
                      role="img"
                      :aria-label="`Preview of ${file.name}`"/>

                  <!-- File Icon (Non-Images) -->
                  <div
                      v-else-if="file.url"
                      class="file-icon flex-shrink-0 rounded-2 d-flex align-items-center justify-content-center"
                      :class="{
                                            'bg-danger-subtle text-danger': file.mime_type?.includes('pdf'),
                                            'bg-primary-subtle text-primary': file.mime_type?.includes('word'),
                                            'bg-success-subtle text-success': file.mime_type?.includes('excel') || file.mime_type?.includes('sheet'),
                                            'bg-warning-subtle text-warning': file.mime_type?.includes('zip') || file.mime_type?.includes('rar'),
                                            'bg-info-subtle text-info': file.mime_type?.includes('video'),
                                            'bg-secondary-subtle text-secondary': !file.mime_type
                                        }">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor"
                         viewBox="0 0 16 16">
                      <path
                          d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z"/>
                    </svg>
                  </div>

                  <!-- File Info -->
                  <div class="media-item-info flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                      <h6 class="file-name mb-0 text-truncate fw-medium" :title="file.name">
                        {{ file.name }}
                      </h6>
                      <span v-if="file.url"
                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                     fill="currentColor" class="me-1" viewBox="0 0 16 16">
                                                    <path
                                                        d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                                                </svg>
                                                Uploaded
                                            </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                                            <span class="file-size badge bg-light text-secondary-emphasis small">
                                                {{ file.human_size || formattedFileSize(file.size) }}
                                            </span>
                      <span v-if="file.mime_type" class="badge bg-light text-secondary-emphasis small text-truncate"
                            style="max-width: 120px;">
                                                {{ file.mime_type }}
                                            </span>
                    </div>

                    <!-- Error Message -->
                    <div v-if="file.error" class="alert alert-danger alert-sm p-2 mb-0 mt-2">
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="me-1"
                           viewBox="0 0 16 16">
                        <path
                            d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                      </svg>
                      {{ file.error }}
                    </div>

                    <!-- Progress Bar -->
                    <div v-if="file.progress !== null && file.progress < 100" class="mt-2">
                      <div class="progress" style="height: 6px;">
                        <div
                            class="progress-bar progress-bar-striped progress-bar-animated"
                            :class="{'bg-danger': file.error, 'bg-primary': !file.error}"
                            :style="{width: `${file.progress}%`}"
                            role="progressbar"
                            :aria-valuenow="file.progress"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                      </div>
                      <div class="text-center mt-1">
                        <small class="text-muted">{{ file.progress }}%</small>
                      </div>
                    </div>
                  </div>

                  <!-- Actions -->
                  <div class="actions flex-shrink-0 d-flex gap-2">
                    <!-- Download Button -->
                    <a
                        v-if="file.url && !file.progress"
                        :href="file.url"
                        :download="file.name"
                        class="btn btn-sm btn-outline-primary rounded-circle p-2"
                        style="width: 36px; height: 36px;"
                        title="Download"
                        @click.stop>
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                           viewBox="0 0 16 16">
                        <path
                            d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                        <path
                            d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                      </svg>
                    </a>

                    <!-- Delete/Cancel Button -->
                    <button
                        type="button"
                        class="btn btn-sm rounded-circle p-2"
                        :class="file.progress !== null && file.progress < 100 ? 'btn-outline-warning' : 'btn-outline-danger'"
                        style="width: 36px; height: 36px;"
                        :title="file.progress !== null && file.progress < 100 ? 'Cancel Upload' : 'Remove'"
                        @click="file.progress !== null && file.progress < 100 ? cancelUpload(file) : deleteFile(file)">
                      <svg v-if="file.progress !== null && file.progress < 100" xmlns="http://www.w3.org/2000/svg"
                           width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path
                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                      </svg>
                      <svg v-else xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                           viewBox="0 0 16 16">
                        <path
                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
                        <path
                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </slot>

    <!-- Max Files Warning -->
    <div v-if="maxFiles && files.length >= maxFiles" class="alert alert-warning d-flex align-items-center mt-3"
         role="alert">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="flex-shrink-0 me-2"
           viewBox="0 0 16 16">
        <path
            d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
      </svg>
      <div>
        Maximum number of files ({{ maxFiles }}) reached. Remove files to upload more.
      </div>
    </div>
  </div>
</template>

<script setup>
import {ref, computed} from 'vue';
import {uuid} from 'vue3-uuid';
import axios from 'axios';

// Props
const props = defineProps({
  label: {
    type: String,
    default: ''
  },
  model: {
    type: String,
    required: true
  },
  zone: {
    type: String,
    required: true
  },
  multiple: {
    type: Boolean,
    default: false
  },
  maxFiles: {
    type: Number,
    default: null
  },
  accept: {
    type: String,
    default: '*'
  },
  inputError: {
    type: String
  },
  helperText: {
    type: String,
    default: ''
  },
  uploadRoute: {
    type: String,
    default: null
  },
  deleteRoute: {
    type: String,
    default: null
  }
});

// Model
const media = defineModel();

// Computed
const inputId = computed(() => `media-${props.zone}-${uuid.v1()}`);

const uploadUrl = computed(() => {
  return props.uploadRoute || route('media-zone.store');
});

// Refs
const files = ref(
    props.multiple
        ? (Array.isArray(media.value) ? [...media.value] : [])
        : (media.value ? [media.value] : [])
);

const mediaInput = ref(null);

// Methods
const uploadMedia = async (event) => {
  const selectedFiles = Array.from(event.target.files);

  if (!selectedFiles.length) return;

  // Check max files limit
  if (props.maxFiles && (files.value.length + selectedFiles.length) > props.maxFiles) {
    alert(`You can only upload ${props.maxFiles} file(s) maximum.`);
    event.target.value = null;
    return;
  }

  const uploadPromises = prepareUploadPromises(selectedFiles);

  try {
    await Promise.all(uploadPromises);
  } catch (e) {
    console.error('Upload error:', e);
  } finally {
    event.target.value = null;
  }
};

const prepareUploadPromises = (selectedFiles) => {
  return selectedFiles.map(async (file) => {
    const formData = new FormData();

    formData.append('model', props.model);
    formData.append('zone', props.zone);
    formData.append(props.zone, file);

    const fileToUpload = {
      id: uuid.v1(),
      name: file.name,
      size: file.size,
      progress: 0,
      abortController: new AbortController(),
      error: null,
    };

    if (props.multiple) {
      files.value.push(fileToUpload);
    } else {
      // Remove existing files
      for (const f of files.value) {
        if (f.url) {
          await deleteFile(f);
        } else {
          removeFile(f);
        }
      }
      files.value = [fileToUpload];
    }

    const fileReference = files.value.find(f => f.id === fileToUpload.id);

    const config = {
      onUploadProgress: (progressEvent) => {
        fileReference.progress = Math.round(
            (progressEvent.loaded * 100) / progressEvent.total
        );
      },
      signal: fileReference.abortController.signal,
    };

    try {
      const response = await axios.post(uploadUrl.value, formData, config);

      const fileIndex = files.value.findIndex(f => f.id === fileReference.id);

      if (fileIndex !== -1) {
        files.value.splice(fileIndex, 1, response.data.data);
      }

      updateMedia();
    } catch (e) {
      if (axios.isCancel(e)) {
        // Upload was cancelled
        return;
      }

      if (e.response?.status === 422) {
        fileReference.error = e.response.data.message || 'Validation failed';
      } else {
        fileReference.error = 'Upload failed';
      }
    }
  });
};

const updateMedia = () => {
  const filesToUpdate = files.value.filter(f => f.url);

  media.value = props.multiple ? filesToUpdate : filesToUpdate[0];
};

const cancelUpload = (file) => {
  file.abortController.abort();
  files.value = files.value.filter(f => f.id !== file.id);
};

const deleteFile = async (file) => {
  try {
    const deleteUrl = props.deleteRoute
        ? props.deleteRoute.replace(':id', file.id)
        : route('media-zone.destroy', file.id);

    await axios.delete(deleteUrl);

    removeFile(file);
    updateMedia();
  } catch (e) {
    console.error('Delete error:', e);
  }
};

const removeFile = (file) => {
  files.value = files.value.filter(f => f.id !== file.id);
};

const isImage = (file) => {
  return file.url && file.mime_type && file.mime_type.startsWith('image/');
};

const formattedFileSize = (size) => {
  if (!size) return '';

  if (size < 1024) return `${size} B`;
  if (size < 1024 * 1024) return `${(size / 1024).toFixed(2)} KB`;
  if (size < 1024 * 1024 * 1024) return `${(size / (1024 * 1024)).toFixed(2)} MB`;

  return `${(size / (1024 * 1024 * 1024)).toFixed(2)} GB`;
};
</script>

<style lang="scss" scoped>
.media-zone-upload {
  .img-preview {
    width: 64px;
    height: 64px;
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    border: 2px solid rgba(0, 0, 0, 0.1);
  }

  .file-icon {
    width: 64px;
    height: 64px;
    border: 2px solid currentColor;
  }

  .media-file-item {
    transition: all 0.2s ease;

    &:hover {
      box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.1);
      transform: translateY(-1px);
    }
  }

  .file-name {
    font-size: 0.95rem;
    color: #212529;
  }

  .min-w-0 {
    min-width: 0;
  }

  .alert-sm {
    font-size: 0.875rem;
  }
}
</style>