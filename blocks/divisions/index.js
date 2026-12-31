import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import edit from './edit';
import mdiIcon from '../../scripts/mdiIcon';
import metadata from './block.json';

registerBlockType('gii-blocks/divisions', {
    icon: mdiIcon(metadata.mdiIcon),
    edit,
    save: () => <InnerBlocks.Content />, // The rest comes from render.php.
});
