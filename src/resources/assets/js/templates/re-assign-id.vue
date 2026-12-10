<!--
  - Copyright (C) 2025 European Union
  - This program is free software: you can redistribute it and/or modify it under the terms of the
  - EUROPEAN UNION PUBLIC LICENCE v. 1.2 as published by the European Union.
  - This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied
  - warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the EUROPEAN UNION PUBLIC LICENCE v. 1.2 for
  - further details. You should have received a copy of the EUROPEAN UNION PUBLIC LICENCE v. 1.2. along with this program.
  - If not, see <https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12 >.
  -->

<template>

    <div class="mt-4 text-xs flex flex-col gap-2 items-center">

        <div>
            <i class="fa-solid fa-triangle-exclamation text-red-600 mr-1"></i>
            <span class="font-bold">{{ Locale.getLabel('imet-core::common.non_existant_wdpa.wdpa_not_exist_anymore', {site_id: props.former_site_id}) }}</span>
        </div>

        <dialog-box ref="reAssignIdDialog">

            <!-- anchor -->
            <template v-slot:dialog-anchor>
                <button type="button" class="btn-nav small">
                    <i class="fa-solid fa-repeat mr-1"></i>{{ Locale.getLabel('imet-core::common.non_existant_wdpa.assing_new_id') }}
                </button>
            </template>


            <!-- dialog -->
            <template v-slot:dialog-content>
                <div class="with_header_and_footer">

                    <!-- dialog header -->
                    <div class="header">
                        <div class="dialog-title">{{ Locale.getLabel('imet-core::common.non_existant_wdpa.assing_new_id') }}</div>
                        <button type="button" class="close" v-on:click=closeDialog><i class="fa fa-times black"></i></button>
                    </div>

                    <!-- dialog body -->
                    <div class="body text-sm">
                        <div>
                            <i class="fa-solid fa-triangle-exclamation text-red-600 mr-1"></i>
                            {{ Locale.getLabel('imet-core::common.non_existant_wdpa.wdpa_not_exist_anymore', {site_id: props.former_site_id}) }} <br />
                            {{ Locale.getLabel('imet-core::common.non_existant_wdpa.select_new_id') }}
                        </div>

                        <!-- Search by key -->
                        <div class="flex gap-1 items-center justify-center my-2">
                            <i>{{ Locale.getLabel('modular-forms::common.search_item') }}: </i>
                            <input type="text" class="field-edit dialog_search_by_key"
                                   v-model="searchKey"
                                   v-on:keydown.enter.prevent="applySearch"
                            />
                            <button type="button" class="btn-nav small"
                                    v-on:click="applySearch">
                                {{ Locale.getLabel('modular-forms::common.search') }}
                            </button>
                        </div>

                        <!-- Loading icon -->
                        <div class="dialog_search_loading" v-if="isSearching">
                            <br />
                            <i class="fa fa-spinner fa-spin fa-2x primary-800"></i>
                        </div>

                        <!-- Search Result -->
                        <table class="striped dialog_search_results" v-if="searchExecuted">
                            <thead>
                            <tr>
                                <th></th>
                                <th>{{ Locale.getLabel('imet-core::common.name') }}</th>
                                <th>{{ Locale.getLabel('imet-core::common.protected_area.wdpa_id',1) }}</th>
                                <th>{{ Locale.getLabel('imet-core::common.country') }}</th>
                                <th>{{ Locale.getLabel('imet-core::common.protected_area.iucn_category') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(item) in searchResults">
                                <td>
                                    <input type="radio"
                                           :name="'assign_id_radio'"
                                           v-on:click="selectResultItem(item.wdpa_id)"
                                    />
                                </td>
                                <td><span class="result_left"><b>{{ item.name }}</b></span></td>
                                <td><a v-if="item.wdpa_id!==null"
                                       target="_blank"
                                       :href="'https://www.protectedplanet.net/'+item.wdpa_id">{{ item.wdpa_id }}</a></td>
                                <td>{{ item.country_name }}</td>
                                <td>{{ item.iucn_category }}</td>
                            </tr>
                            </tbody>
                        </table>


                    </div>

                    <!-- dialog footer -->
                    <div class="footer">
                        <div v-html="errorLabel" class="error text-sm"></div>
                        <div class="spacer"></div>

                        <!-- cancel -->
                        <button type="button"
                                class="btn-nav gray small"
                                v-on:click=closeDialog
                        >{{ Locale.getLabel('modular-forms::common.cancel') }}</button>

                        <!-- apply -->
                        <form style="display: inline-block"
                              method="GET" :action=applyNewIdUrl>
                            <input type="hidden" name="_token" :value=csrfToken />
                            <button type="submit" class="btn-nav small dark">
                                {{ Locale.getLabel('modular-forms::common.apply') }}
                            </button>
                        </form>

                    </div>

                </div>
            </template>


        </dialog-box>
    </div>

</template>

<script setup>

    import { ref, computed } from "vue";
    import dialogBox from "@modular-forms/js/templates/dialog_box.vue";

    const props = defineProps({
        former_site_id: {
            type: String,
            default: null
        },
        searchUrl: {
            type: String,
            default: null
        },
        applyUrl: {
            type: String,
            default: null
        },
    });

    const Locale = window.ModularForms.Helpers.Locale;
    const csrfToken = window.Laravel.csrfToken;
    const reAssignIdDialog = ref(null);

    const searchKey = ref('');
    const isSearching = ref(false);
    const searchExecuted = ref(false);
    const searchResults = ref({});
    const selectedItem = ref(null);
    const errorLabel = ref(null);

    const applyNewIdUrl= computed(() => {
        return selectedItem.value!==null
            ? props.applyUrl.replace('___id___', selectedItem.value)
            : null;
    });

    function applySearch() {

        resetSearch();
        isSearching.value = true;

        fetch(props.searchUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                "X-CSRF-Token": window.Laravel.csrfToken
            },
            body: JSON.stringify({
                'search_key': searchKey.value
            })
        })
            .then((response) => response.json())
            .then(function(data){
                searchResults.value = data['records'];
                searchExecuted.value = true;
                isSearching.value = false;
            })
            .catch(function () {
                setError();
            })

    }

    function selectResultItem(item){
        selectedItem.value = item;
    }


    function setError(label = null){
        label = label===null
            ? Locale.getLabel('modular-forms::common.saved_error')
            : label;
        errorLabel.value = Locale.getLabel(label);
    }

    function resetSearch(){
        isSearching.value = false;
        searchExecuted.value = false;
        searchResults.value = {};
        selectedItem.value = null;
        errorLabel.value = null;
    }

    function closeDialog() {
        resetSearch();
        reAssignIdDialog.value.closeDialog();
    }

</script>
