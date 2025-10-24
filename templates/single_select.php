<?php
if (isset($select['label'])) {
    ?>
    <label for="<?php echo $select['id'] ?>" class="<?php echo $select['label']['text'] ?>">
        <?php echo $select['label']['text'] ?>
    </label>
    <?php
}
?>

<select id="<?php echo $select['id'] ?>" class="<?php echo $select['className'] ?>" 
    <?php
    foreach ($select['attributes'] as $attr => $value) {
        echo " " . $attr . '="' . $value . '"';
    }
    ?>
>
    <?php
    foreach ($select['options'] as $option) {
        $selected = (isset($select['selected']) && $select['selected'] == $option['value']) ? 'selected' : '';
        ?>
        <option value="<?php echo $option['value']; ?>" <?php echo $selected; ?>><?php echo $option['text']; ?></option>
        <?php
    }
    ?>
</select>