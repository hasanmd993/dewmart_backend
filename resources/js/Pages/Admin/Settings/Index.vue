<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Store,
    DollarSign,
    Percent,
    Truck,
    Save,
    CheckCircle2,
    Sliders,
    Image as ImageIcon,
    UploadCloud,
    Trash2,
    Globe,
    Loader2,
    Sparkles,
    Compass,
    Zap,
    MapPin,
    Share2,
    Plus,
    Megaphone
} from 'lucide-vue-next';

const props = defineProps({
    settings: Object,
});

function parseJsonSetting(key, fallback = []) {
    const raw = props.settings?.[key]?.value;
    if (!raw) return fallback;
    if (Array.isArray(raw)) return raw;
    try {
        const parsed = JSON.parse(raw);
        return Array.isArray(parsed) ? parsed : fallback;
    } catch {
        return fallback;
    }
}

const locationsList = ref(parseJsonSetting('storefront.locations', []));
const districtsList = ref(parseJsonSetting('shipping.districts', []));
const concernsList = ref(parseJsonSetting('storefront.skin_concerns', []));
const newDistrict = ref('');

function addDistrict() {
    const val = newDistrict.value.trim();
    if (val && !districtsList.value.includes(val)) {
        districtsList.value.push(val);
    }
    newDistrict.value = '';
}

function removeDistrict(idx) {
    districtsList.value.splice(idx, 1);
}

function addLocation() {
    locationsList.value.push({
        id: `outlet-${Date.now()}`,
        name: '',
        area: '',
        city: '',
        address: '',
        phone: '',
        hours: '10:00 AM - 9:00 PM',
    });
}

function removeLocation(idx) {
    locationsList.value.splice(idx, 1);
}

function addConcern() {
    concernsList.value.push({
        title: '',
        subtitle: '',
        href: '/category/skincare',
    });
}

function removeConcern(idx) {
    concernsList.value.splice(idx, 1);
}

const logoInput = ref(null);
const faviconInput = ref(null);

const logoPreview = ref(props.settings?.store_logo?.value || null);
const faviconPreview = ref(props.settings?.store_favicon?.value || null);

const form = useForm({
    settings: {
        store_name: props.settings?.store_name?.value || props.settings?.['general.store_name']?.value || 'Dew Mart BD',
        'general.store_tagline': props.settings?.['general.store_tagline']?.value || 'Authentic Beauty & Skincare',
        'marketing.announcement_text': props.settings?.['marketing.announcement_text']?.value || 'Free nationwide express shipping on all orders over ৳1,000!',
        store_email: props.settings?.store_email?.value || props.settings?.['contact.email']?.value || 'support@dewmartbd.com',
        store_phone: props.settings?.store_phone?.value || props.settings?.['contact.phone']?.value || '+880-1700-000000',
        whatsapp_number: props.settings?.whatsapp_number?.value || props.settings?.store_phone?.value || props.settings?.['contact.phone']?.value || '+8801700000000',
        bkash_number: props.settings?.bkash_number?.value || props.settings?.store_phone?.value || props.settings?.['contact.phone']?.value || '',
        nagad_number: props.settings?.nagad_number?.value || props.settings?.store_phone?.value || props.settings?.['contact.phone']?.value || '',
        steadfast_api_key: props.settings?.steadfast_api_key?.value || '',
        steadfast_secret_key: props.settings?.steadfast_secret_key?.value || '',
        pathao_client_id: props.settings?.pathao_client_id?.value || '',
        pathao_client_secret: props.settings?.pathao_client_secret?.value || '',
        pathao_store_id: props.settings?.pathao_store_id?.value || '',
        pathao_access_token: props.settings?.pathao_access_token?.value || '',
        store_address: props.settings?.store_address?.value || props.settings?.['contact.address']?.value || 'House 12, Road 5, Dhanmondi, Dhaka-1205, Bangladesh',
        social_facebook: props.settings?.social_facebook?.value || props.settings?.['social.facebook']?.value || '',
        social_instagram: props.settings?.social_instagram?.value || props.settings?.['social.instagram']?.value || '',
        social_twitter: props.settings?.social_twitter?.value || props.settings?.['social.twitter']?.value || '',
        social_youtube: props.settings?.social_youtube?.value || props.settings?.['social.youtube']?.value || '',
        currency_symbol: props.settings?.currency_symbol?.value || '৳',
        currency_code: props.settings?.currency_code?.value || 'BDT',
        tax_rate_percentage: props.settings?.tax_rate_percentage?.value || '0',
        flat_shipping_rate: props.settings?.flat_shipping_rate?.value || props.settings?.['shipping.default_fee']?.value || '100.00',
        free_shipping_threshold: props.settings?.free_shipping_threshold?.value || props.settings?.['shipping.free_shipping_threshold']?.value || '1000.00',
        'storefront.locations': JSON.stringify(locationsList.value),
        'shipping.districts': JSON.stringify(districtsList.value),
        'storefront.skin_concerns': JSON.stringify(concernsList.value),
    },
    store_logo_file: null,
    store_favicon_file: null,
    remove_logo: false,
    remove_favicon: false,
});

function handleLogoChange(e) {
    const file = e.target.files[0];
    if (file) {
        form.store_logo_file = file;
        form.remove_logo = false;
        logoPreview.value = URL.createObjectURL(file);
    }
}

function removeLogo() {
    form.store_logo_file = null;
    form.remove_logo = true;
    logoPreview.value = null;
    if (logoInput.value) logoInput.value.value = '';
}

function handleFaviconChange(e) {
    const file = e.target.files[0];
    if (file) {
        form.store_favicon_file = file;
        form.remove_favicon = false;
        faviconPreview.value = URL.createObjectURL(file);
    }
}

function removeFavicon() {
    form.store_favicon_file = null;
    form.remove_favicon = true;
    faviconPreview.value = null;
    if (faviconInput.value) faviconInput.value.value = '';
}

function submit() {
    form.settings['storefront.locations'] = JSON.stringify(locationsList.value.filter(l => l.name?.trim()));
    form.settings['shipping.districts'] = JSON.stringify(districtsList.value);
    form.settings['storefront.skin_concerns'] = JSON.stringify(concernsList.value.filter(c => c.title?.trim()));
    form.post(route('admin.settings.update'), {
        preserveScroll: true,
        forceFormData: true,
    });
}
</script>

<template>
    <AdminLayout>
        <Head title="Store Settings & Branding - Admin" />

        <template #header>
            <div class="flex items-center justify-between w-full">
                <div>
                    <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">Store Preferences & Brand Identity</h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Configure store logo, favicon, metadata, currency, tax rules, and delivery fees</p>
                </div>
            </div>
        </template>

        <form @submit.prevent="submit" class="w-full space-y-6">
            <!-- Brand Identity & Assets Card (Logo & Favicon) -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                        <Sparkles class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Brand Assets & Logo</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Upload your store's dashboard logo and browser tab favicon</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Dashboard Logo Upload -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                                Dashboard & Store Logo
                            </label>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Recommended size: 200×200px or rectangular vector. Supports PNG, SVG, JPG, WebP.
                            </p>
                        </div>

                        <!-- Logo Preview & Actions -->
                        <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60">
                            <!-- Logo Box Preview -->
                            <div class="w-24 h-24 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-2 flex items-center justify-center shrink-0 shadow-xs relative overflow-hidden">
                                <img
                                    v-if="logoPreview"
                                    :src="logoPreview"
                                    alt="Logo Preview"
                                    class="max-w-full max-h-full object-contain"
                                />
                                <div v-else class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500">
                                    <Store class="w-8 h-8 opacity-40" />
                                    <span class="text-[9px] font-bold mt-1 uppercase tracking-wider">Default</span>
                                </div>
                            </div>

                            <div class="flex-1 space-y-2.5 text-center sm:text-left">
                                <input
                                    ref="logoInput"
                                    type="file"
                                    accept="image/png, image/jpeg, image/webp, image/svg+xml"
                                    class="hidden"
                                    @change="handleLogoChange"
                                />
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                    <button
                                        type="button"
                                        @click="logoInput?.click()"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs cursor-pointer transition-all"
                                    >
                                        <UploadCloud class="w-4 h-4" />
                                        {{ logoPreview ? 'Change Logo' : 'Upload Logo' }}
                                    </button>
                                    <button
                                        v-if="logoPreview"
                                        type="button"
                                        @click="removeLogo"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/40 cursor-pointer transition-colors"
                                    >
                                        <Trash2 class="w-3.5 h-3.5" />
                                        Remove
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400">Appears in sidebar, mobile header, and invoices.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Favicon Upload -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                                Browser Favicon
                            </label>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Displayed in browser tabs and bookmarks. Supports ICO, PNG, SVG (32×32px recommended).
                            </p>
                        </div>

                        <!-- Favicon Mockup & Actions -->
                        <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60">
                            <!-- Mini Browser Tab Preview Mockup -->
                            <div class="w-36 h-20 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-2.5 flex flex-col justify-between shrink-0 shadow-xs">
                                <div class="flex items-center gap-1.5 pb-1 border-b border-slate-100 dark:border-slate-800">
                                    <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                </div>
                                <div class="flex items-center gap-2 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded-lg">
                                    <img
                                        v-if="faviconPreview"
                                        :src="faviconPreview"
                                        alt="Favicon"
                                        class="w-4 h-4 rounded object-contain shrink-0"
                                    />
                                    <Globe v-else class="w-4 h-4 text-indigo-500 shrink-0" />
                                    <span class="text-[10px] font-medium text-slate-700 dark:text-slate-300 truncate">
                                        {{ form.settings.store_name }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex-1 space-y-2.5 text-center sm:text-left">
                                <input
                                    ref="faviconInput"
                                    type="file"
                                    accept=".ico, image/png, image/svg+xml, image/webp"
                                    class="hidden"
                                    @change="handleFaviconChange"
                                />
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                    <button
                                        type="button"
                                        @click="faviconInput?.click()"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs cursor-pointer transition-all"
                                    >
                                        <UploadCloud class="w-4 h-4" />
                                        {{ faviconPreview ? 'Change Favicon' : 'Upload Favicon' }}
                                    </button>
                                    <button
                                        v-if="faviconPreview"
                                        type="button"
                                        @click="removeFavicon"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/40 cursor-pointer transition-colors"
                                    >
                                        <Trash2 class="w-3.5 h-3.5" />
                                        Remove
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400">Updates the browser tab icon automatically.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- General Store Information & Currency Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- General Store Information -->
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                            <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                                <Store class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">General Information</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Primary store identity and contact details</p>
                            </div>
                        </div>

                        <div class="space-y-4 pt-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Store Name</label>
                                <input
                                    v-model="form.settings.store_name"
                                    type="text"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Store Tagline</label>
                                <input
                                    v-model="form.settings['general.store_tagline']"
                                    type="text"
                                    placeholder="Authentic Beauty & Skincare"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                                    <Megaphone class="w-3.5 h-3.5 text-indigo-500" />
                                    <span>Top Announcement Bar</span>
                                </label>
                                <input
                                    v-model="form.settings['marketing.announcement_text']"
                                    type="text"
                                    placeholder="Free nationwide express shipping on all orders over ৳1,000!"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Support Email</label>
                                <input
                                    v-model="form.settings.store_email"
                                    type="email"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Contact Phone</label>
                                <input
                                    v-model="form.settings.store_phone"
                                    type="text"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">WhatsApp Number (with country code)</label>
                                <input
                                    v-model="form.settings.whatsapp_number"
                                    type="text"
                                    placeholder="+8801700000000"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                                />
                                <p class="text-[11px] text-slate-400 mt-1">Used by the storefront floating WhatsApp click-to-message button.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                                    <MapPin class="w-3.5 h-3.5 text-indigo-500" />
                                    <span>Store Physical Address</span>
                                </label>
                                <textarea
                                    v-model="form.settings.store_address"
                                    rows="2"
                                    placeholder="e.g. House 12, Road 5, Dhanmondi, Dhaka-1205, Bangladesh"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all resize-none"
                                />
                                <p class="text-[11px] text-slate-400 mt-1">Displayed dynamically in storefront footer, contact section, and invoices.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Currency & Localization -->
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <DollarSign class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Currency & Pricing</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Display currency format and ISO code</p>
                            </div>
                        </div>

                        <div class="space-y-4 pt-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Currency Symbol</label>
                                <input
                                    v-model="form.settings.currency_symbol"
                                    type="text"
                                    placeholder="৳"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Currency Code (ISO)</label>
                                <input
                                    v-model="form.settings.currency_code"
                                    type="text"
                                    placeholder="BDT"
                                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 uppercase transition-all"
                                />
                            </div>
                            <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/40 rounded-2xl text-xs text-slate-500 dark:text-slate-400">
                                💡 Prices across the store and customer invoices will automatically reflect <strong class="text-slate-800 dark:text-slate-200">{{ form.settings.currency_symbol }} ({{ form.settings.currency_code }})</strong>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Taxes & Shipping (Full Width) -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                        <Truck class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Shipping & Tax Rules</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Default checkout tax percentages and flat rate delivery fees</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Tax Rate (%)</label>
                        <input
                            v-model="form.settings.tax_rate_percentage"
                            type="number"
                            step="0.01"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                        <p class="text-[11px] text-slate-400 mt-1">Applied automatically to checkout order totals.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Flat Shipping Fee (৳)</label>
                        <input
                            v-model="form.settings.flat_shipping_rate"
                            type="number"
                            step="0.01"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                        <p class="text-[11px] text-slate-400 mt-1">Standard courier shipping rate for deliveries.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Free Shipping Above (৳)</label>
                        <input
                            v-model="form.settings.free_shipping_threshold"
                            type="number"
                            step="0.01"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                        <p class="text-[11px] text-slate-400 mt-1">Orders exceeding this amount receive free delivery.</p>
                    </div>
                </div>

            <!-- Social Media Channels (Full Width) -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                        <Share2 class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Social Media & Community Links</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Configure profile URLs for footer and storefront social badges</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Facebook Page URL</label>
                        <input
                            v-model="form.settings.social_facebook"
                            type="url"
                            placeholder="https://facebook.com/dewmart"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Instagram Profile URL</label>
                        <input
                            v-model="form.settings.social_instagram"
                            type="url"
                            placeholder="https://instagram.com/dewmart"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">YouTube Channel URL</label>
                        <input
                            v-model="form.settings.social_youtube"
                            type="url"
                            placeholder="https://youtube.com/@dewmart"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">X (Twitter) URL</label>
                        <input
                            v-model="form.settings.social_twitter"
                            type="url"
                            placeholder="https://x.com/dewmart"
                            class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                    </div>
                </div>
            </div>

            <!-- Storefront Delivery Districts, Outlets & Concerns -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Delivery Districts -->
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                        <div class="w-10 h-10 rounded-2xl bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
                            <Truck class="w-5 h-5" />
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">Checkout Delivery Districts</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">District options shown in the storefront checkout dropdown</p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <input
                            v-model="newDistrict"
                            @keyup.enter.prevent="addDistrict"
                            type="text"
                            placeholder="Add district (e.g., Dhaka, Chattogram)"
                            class="flex-1 px-4 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100"
                        />
                        <button
                            type="button"
                            @click="addDistrict"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold cursor-pointer"
                        >
                            <Plus class="w-3.5 h-3.5" />
                            Add
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="(dist, idx) in districtsList"
                            :key="dist + idx"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200"
                        >
                            {{ dist }}
                            <button type="button" @click="removeDistrict(idx)" class="text-slate-400 hover:text-rose-500 cursor-pointer">×</button>
                        </span>
                        <p v-if="districtsList.length === 0" class="text-xs text-slate-400">No custom districts added (storefront uses default districts).</p>
                    </div>
                </div>

                <!-- Shop by Skin Concern -->
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                                <Sparkles class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Shop by Concern Cards</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Homepage concern highlights &amp; links</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="addConcern"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer"
                        >
                            <Plus class="w-3.5 h-3.5" />
                            Add
                        </button>
                    </div>

                    <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                        <div
                            v-for="(concern, idx) in concernsList"
                            :key="idx"
                            class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/60 space-y-2"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <input
                                    v-model="concern.title"
                                    type="text"
                                    placeholder="Title (e.g., Acne & Blemishes)"
                                    class="flex-1 px-3 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs"
                                />
                                <button type="button" @click="removeConcern(idx)" class="text-rose-500 hover:text-rose-600 p-1 cursor-pointer">
                                    <Trash2 class="w-3.5 h-3.5" />
                                </button>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <input
                                    v-model="concern.subtitle"
                                    type="text"
                                    placeholder="Subtitle"
                                    class="px-3 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs"
                                />
                                <input
                                    v-model="concern.href"
                                    type="text"
                                    placeholder="/category/skincare"
                                    class="px-3 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono"
                                />
                            </div>
                        </div>
                        <p v-if="concernsList.length === 0" class="text-xs text-slate-400">No custom concern cards configured.</p>
                    </div>
                </div>
            </div>

            <!-- Storefront Physical Outlets / Locations -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                            <MapPin class="w-5 h-5" />
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">Physical Store Outlets &amp; Locations</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Displayed on the storefront /outlets and /stores pages</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="addLocation"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold cursor-pointer"
                    >
                        <Plus class="w-3.5 h-3.5" />
                        Add Outlet
                    </button>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="(loc, idx) in locationsList"
                        :key="loc.id || idx"
                        class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/60 grid grid-cols-1 sm:grid-cols-3 gap-3 relative"
                    >
                        <input v-model="loc.name" type="text" placeholder="Outlet Name (e.g., Dhanmondi Flagship)" class="px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs" />
                        <input v-model="loc.area" type="text" placeholder="Area (e.g., Dhanmondi)" class="px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs" />
                        <input v-model="loc.city" type="text" placeholder="City (e.g., Dhaka)" class="px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs" />
                        <input v-model="loc.address" type="text" placeholder="Full Street Address" class="sm:col-span-2 px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs" />
                        <div class="flex gap-2">
                            <input v-model="loc.phone" type="text" placeholder="Phone" class="flex-1 px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs" />
                            <input v-model="loc.hours" type="text" placeholder="Hours" class="flex-1 px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs" />
                            <button type="button" @click="removeLocation(idx)" class="px-2.5 py-2 rounded-xl text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/30 cursor-pointer">
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                    <p v-if="locationsList.length === 0" class="text-xs text-slate-400">No outlets configured yet. Click "Add Outlet" to manage physical store locations.</p>
                </div>
            </div>

            <!-- Payment Wallets & Courier API Credentials -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xs space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                        <Truck class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Payment Wallets &amp; Courier API Credentials</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Configure checkout bKash/Nagad merchant numbers and live Steadfast / Pathao API keys</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">bKash Merchant / Personal Number</label>
                        <input v-model="form.settings.bkash_number" type="text" placeholder="01XXXXXXXXX" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nagad Merchant / Personal Number</label>
                        <input v-model="form.settings.nagad_number" type="text" placeholder="01XXXXXXXXX" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs text-slate-800 dark:text-slate-100" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Steadfast API Key</label>
                        <input v-model="form.settings.steadfast_api_key" type="text" placeholder="Steadfast Api-Key" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs font-mono text-slate-800 dark:text-slate-100" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Steadfast Secret Key</label>
                        <input v-model="form.settings.steadfast_secret_key" type="password" placeholder="Steadfast Secret-Key" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs font-mono text-slate-800 dark:text-slate-100" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Pathao Store ID</label>
                        <input v-model="form.settings.pathao_store_id" type="text" placeholder="Pathao Store ID" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs font-mono text-slate-800 dark:text-slate-100" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Pathao Client ID</label>
                        <input v-model="form.settings.pathao_client_id" type="text" placeholder="Pathao Client ID" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs font-mono text-slate-800 dark:text-slate-100" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Pathao Client Secret</label>
                        <input v-model="form.settings.pathao_client_secret" type="password" placeholder="Pathao Client Secret" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs font-mono text-slate-800 dark:text-slate-100" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Pathao Access Token</label>
                        <input v-model="form.settings.pathao_access_token" type="password" placeholder="Optional Bearer Token" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 rounded-2xl text-xs font-mono text-slate-800 dark:text-slate-100" />
                    </div>
                </div>
            </div>
         </div>

            <!-- Save Action Bar -->
            <div class="flex items-center justify-between pt-2">
                <p class="text-xs text-slate-400">Settings take effect immediately upon saving.</p>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-md shadow-indigo-600/25 transition-all cursor-pointer disabled:opacity-60"
                >
                    <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                    <Save v-else class="w-4 h-4" />
                    Save All Preferences
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
