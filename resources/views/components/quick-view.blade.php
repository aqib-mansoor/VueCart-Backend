<!-- QUICK VIEW MODAL -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-container">
        <x-button variant="close" id="closeModal">&times;</x-button>
        <div class="modal-content-grid">
            <!-- Gallery -->
            <div class="modal-gallery">
                <img src="" alt="Main Image" class="modal-main-img" id="modalMainImg">
                <div class="modal-thumbs" id="modalThumbs">
                    <!-- Loaded dynamically -->
                </div>
            </div>
            <!-- Info -->
            <div class="modal-info-panel">
                <span class="modal-brand" id="modalBrand">Brand</span>
                <h3 class="modal-title" id="modalTitle">Product Title</h3>
                <div class="modal-rating-row">
                    <div class="stars" id="modalStars" style="font-size: 16px;"></div>
                    <span class="rating-cnt" id="modalRatingCount">(0 Reviews)</span>
                </div>
                <div class="modal-price-box">
                    <span class="modal-current-price" id="modalCurrentPrice">$0.00</span>
                    <span class="modal-old-price" id="modalOldPrice">$0.00</span>
                </div>
                <p class="modal-desc" id="modalDesc">Detailed descriptions...</p>
                
                <!-- Variant Choices -->
                <div class="variants-wrap">
                    <div class="variant-title">Choose Option</div>
                    <div class="variant-options">
                        <button class="variant-btn active">Standard</button>
                        <button class="variant-btn">Premium Pack</button>
                    </div>
                </div>

                <!-- Actions -->
                <div class="modal-actions" id="modalActionsWrap">
                    <!-- Loaded dynamically -->
                </div>
            </div>
        </div>
    </div>
</div>
