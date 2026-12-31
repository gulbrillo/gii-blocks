import { __ } from '@wordpress/i18n';
import { InspectorControls, MediaUpload, MediaUploadCheck, RichText, useBlockProps } from '@wordpress/block-editor';
import { Button, FocalPointPicker, FormTokenField, PanelBody, SelectControl, TextControl } from '@wordpress/components';

const EMBLEMS = [
    { value: 'security', label: __('Helmet and swords', 'gii-blocks') },
    { value: 'industry', label: __('Gear', 'gii-blocks') },
    { value: 'commerce', label: __('Ring with four arms', 'gii-blocks') },
    { value: 'science', label: __('DNA', 'gii-blocks') },
    { value: 'competition', label: __('Checkered flag', 'gii-blocks') },
];

// Emblems and pictures come from includes/divisions.php.
const builtIn = (key) => (window.giibDivisions || {})[key] || {};

const ImageButtons = ({ value, onSelect, onReset, choose, reset }) => (
    <div className="gii-div-buttons">
        <MediaUploadCheck>
            <MediaUpload
                allowedTypes={['image']}
                onSelect={onSelect}
                render={({ open }) => (
                    <Button variant="secondary" onClick={open}>
                        {choose}
                    </Button>
                )}
            />
        </MediaUploadCheck>
        {value && (
            <Button variant="link" isDestructive onClick={onReset}>
                {reset}
            </Button>
        )}
    </div>
);

const Edit = ({ attributes, setAttributes, context }) => {
    const { name, slogan, text, roles, emblem, emblemImage, image, imageAlt, focalPoint } = attributes;
    const blockProps = useBlockProps({ className: 'gii-div' });
    const picture = image || builtIn(emblem).image;
    const label = context['gii-blocks/rolesLabel'];
    const visible = context['gii-blocks/visibleRoles'];

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Roles', 'gii-blocks')}>
                    <FormTokenField
                        label={__('Add a role', 'gii-blocks')}
                        value={roles}
                        tokenizeOnBlur
                        onChange={(v) => setAttributes({ roles: v })}
                    />
                </PanelBody>
                <PanelBody title={__('Picture', 'gii-blocks')}>
                    {picture && (
                        <FocalPointPicker
                            label={__('Drag to the part that must stay visible', 'gii-blocks')}
                            url={picture}
                            value={focalPoint}
                            onChange={(v) => setAttributes({ focalPoint: v })}
                        />
                    )}
                    <ImageButtons
                        value={image}
                        choose={__('Choose picture', 'gii-blocks')}
                        reset={__('Use the default', 'gii-blocks')}
                        onSelect={(media) =>
                            setAttributes({
                                image: media.sizes?.large?.url || media.url,
                                imageAlt: media.alt || '',
                                focalPoint: { x: 0.5, y: 0.5 },
                            })
                        }
                        onReset={() => setAttributes({ image: '', imageAlt: '', focalPoint: { x: 0.5, y: 0.5 } })}
                    />
                    <TextControl
                        label={__('Description for screen readers', 'gii-blocks')}
                        value={imageAlt}
                        onChange={(v) => setAttributes({ imageAlt: v })}
                    />
                </PanelBody>
                <PanelBody title={__('Emblem', 'gii-blocks')}>
                    {!emblemImage && (
                        <SelectControl
                            label={__('Emblem', 'gii-blocks')}
                            value={emblem}
                            options={EMBLEMS}
                            onChange={(v) => setAttributes({ emblem: v })}
                        />
                    )}
                    <ImageButtons
                        value={emblemImage}
                        choose={__('Choose own emblem', 'gii-blocks')}
                        reset={__('Use a GII emblem', 'gii-blocks')}
                        onSelect={(media) => setAttributes({ emblemImage: media.url })}
                        onReset={() => setAttributes({ emblemImage: '' })}
                    />
                </PanelBody>
            </InspectorControls>
            <article {...blockProps}>
                {emblemImage ? (
                    <div className="gii-div__sign">
                        <img src={emblemImage} alt="" />
                    </div>
                ) : (
                    <div className="gii-div__sign" dangerouslySetInnerHTML={{ __html: builtIn(emblem).sign || '' }} />
                )}
                <div className="gii-div__picture">
                    {picture && (
                        <img src={picture} alt="" style={{ objectPosition: `${focalPoint.x * 100}% ${focalPoint.y * 100}%` }} />
                    )}
                </div>
                <div className="gii-div__body">
                    <RichText
                        tagName="h3"
                        className="gii-div__name"
                        allowedFormats={[]}
                        placeholder={__('Name', 'gii-blocks')}
                        value={name}
                        onChange={(v) => setAttributes({ name: v })}
                    />
                    <RichText
                        tagName="p"
                        className="gii-div__slogan"
                        allowedFormats={[]}
                        placeholder={__('Slogan', 'gii-blocks')}
                        value={slogan}
                        onChange={(v) => setAttributes({ slogan: v })}
                    />
                    <RichText
                        tagName="p"
                        className="gii-div__text"
                        allowedFormats={['core/bold', 'core/italic', 'core/link']}
                        placeholder={__('What the division does', 'gii-blocks')}
                        value={text}
                        onChange={(v) => setAttributes({ text: v })}
                    />
                    {roles.length > 0 && (
                        <div className="gii-div__roles is-open">
                            {label && <p className="gii-div__label">{label}</p>}
                            <ul>
                                {roles.map((role, index) => (
                                    <li key={role} className={index >= visible ? 'gii-div__extra' : undefined}>
                                        {role}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    )}
                </div>
            </article>
        </>
    );
};

export default Edit;
