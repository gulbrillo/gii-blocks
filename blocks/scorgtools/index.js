import { registerBlockType } from '@wordpress/blocks';

import edit from './edit';
import mdiIcon from '../../scripts/mdiIcon';
import metadata from './block.json';

registerBlockType('gii-blocks/scorgtools', {
    icon: mdiIcon(metadata.mdiIcon),
    edit,
    save: () => null, // Rendered by render.php, so new ops show up on their own.
});
