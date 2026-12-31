<div id="edit-profile-modal" class="ez-pf-edit-modal fixed inset-0 z-[999] flex items-center justify-center transition-all duration-300 opacity-0 invisible pointer-events-none p-4" role="dialog" aria-modal="true" aria-labelledby="edit-profile-title" aria-hidden="true">
    <div class="modal-overlay ez-pf-modal-overlay absolute inset-0"></div>

    <div class="modal-content ez-pf-modal-content relative bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col transform scale-95 transition-transform duration-300">
        <div class="ez-pf-modal-header flex items-center justify-between p-5 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <i data-lucide="user-cog" class="w-6 h-6 text-blue-600" aria-hidden="true"></i>
                <h3 id="edit-profile-title" class="text-xl font-bold text-gray-800">Edit Profil</h3>
            </div>
            <button type="button" class="modal-close-btn ez-pf-modal-close text-gray-400 hover:text-red-500 rounded-full p-1 hover:bg-gray-100" aria-label="Tutup" title="Tutup">
                <i data-lucide="x" class="w-6 h-6" aria-hidden="true"></i>
            </button>
        </div>

        <div class="ez-pf-modal-body p-6 flex-grow overflow-y-auto">
            <form class="space-y-6">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Sampul &amp; Foto Profil</label>
                    <div class="ez-pf-cover-preview relative h-40 bg-gray-200 rounded-lg flex items-center justify-center">
                        <img id="banner-preview" src="/assets/images/header.webp" alt="" class="w-full h-full object-cover rounded-lg">
                        <div class="ez-pf-avatar-preview absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center justify-center w-28 h-28 rounded-full bg-white shadow-lg overflow-hidden border-4 border-white">
                            <img id="avatar-preview" src="/assets/images/profile.png" alt="" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="flex justify-center gap-4 pt-10">
                        <input type="file" id="avatar-upload" class="hidden">
                        <label for="avatar-upload" class="cursor-pointer text-xs font-semibold text-blue-600 hover:underline">Ubah Foto</label>
                        <input type="file" id="banner-upload" class="hidden">
                        <label for="banner-upload" class="cursor-pointer text-xs font-semibold text-blue-600 hover:underline">Ubah Sampul</label>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="full-name" class="font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" id="full-name" value="EazZy Studio" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="space-y-2">
                    <label for="bio" class="font-medium text-gray-700">Bio</label>
                    <textarea id="bio" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ceritakan tentang diri Anda...">Smart App Free for Everyone</textarea>
                </div>

                <div class="space-y-2">
                    <label for="location" class="font-medium text-gray-700">Lokasi</label>
                    <input type="text" id="location" value="Bandung, Indonesia" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </form>
        </div>

        <div class="ez-pf-modal-footer flex justify-end items-center p-5 border-t border-gray-200 bg-gray-50 rounded-b-xl">
            <button type="button" class="modal-close-btn ez-pf-modal-btn ez-pf-modal-btn-cancel bg-white text-gray-700 font-semibold px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-100 transition-colors duration-300 shadow-sm mr-3">
                Batal
            </button>
            <button type="button" class="ez-pf-modal-btn ez-pf-modal-btn-primary bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </div>
</div>
