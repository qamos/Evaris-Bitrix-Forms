<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
?>

<div class="evaris-form-wrapper" id="<?php echo $arResult['FORM_ID']; ?>">
    
    <?php if (!empty($arResult['SUCCESS'])): ?>
        <div class="evaris-form-success">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#4CAF50" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <p><?php echo htmlspecialchars($arResult['SUCCESS_MESSAGE']); ?></p>
        </div>
    <?php else: ?>
        
        <?php if (!empty($arResult['ERROR'])): ?>
            <div class="evaris-form-error">
                <?php echo htmlspecialchars($arResult['ERROR']); ?>
            </div>
        <?php endif; ?>
        
        <form class="evaris-form" method="post" action="<?php echo POST_FORM_ACTION_URI; ?>" <?php echo $arResult['USE_AJAX'] ? 'data-ajax="true"' : ''; ?>>
            <?php echo bitrix_sessid_post(); ?>
            <input type="hidden" name="evaris_form_submit" value="Y">
            <input type="hidden" name="form_time" value="<?php echo $arResult['FORM_TIME']; ?>">
            
            <!-- Honeypot -->
            <div style="position: absolute; left: -9999px;">
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            
            <?php if (!empty($arResult['FORM_TITLE'])): ?>
                <h3 class="evaris-form__title"><?php echo htmlspecialchars($arResult['FORM_TITLE']); ?></h3>
            <?php endif; ?>
            
            <?php foreach ($arResult['FIELDS'] as $field): ?>
                <div class="evaris-form__group">
                    <label for="<?php echo $arResult['FORM_ID']; ?>_<?php echo $field['NAME']; ?>">
                        <?php echo htmlspecialchars($field['LABEL']); ?>
                        <?php if ($field['REQUIRED']): ?><span class="required">*</span><?php endif; ?>
                    </label>
                    
                    <?php if ($field['TYPE'] === 'textarea'): ?>
                        <textarea 
                            name="<?php echo $field['NAME']; ?>" 
                            id="<?php echo $arResult['FORM_ID']; ?>_<?php echo $field['NAME']; ?>"
                            rows="4"
                            <?php echo $field['REQUIRED'] ? 'required' : ''; ?>
                        ></textarea>
                    <?php else: ?>
                        <input 
                            type="<?php echo $field['TYPE']; ?>" 
                            name="<?php echo $field['NAME']; ?>" 
                            id="<?php echo $arResult['FORM_ID']; ?>_<?php echo $field['NAME']; ?>"
                            <?php echo $field['REQUIRED'] ? 'required' : ''; ?>
                        >
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            
            <button type="submit" class="evaris-form__submit">
                <?php echo htmlspecialchars($arResult['BUTTON_TEXT']); ?>
            </button>
        </form>
        
    <?php endif; ?>
</div>
