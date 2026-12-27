import { registerBlockType } from '@wordpress/blocks';

import edit from './edit';
import mdiIcon from '../../scripts/mdiIcon';
import metadata from './block.json';

registerBlockType('gii-blocks/org-structure', {
    icon: mdiIcon(metadata.mdiIcon),
    edit,
    save: () => null, // Rendered by render.php, so promotions show up on their own.
});
