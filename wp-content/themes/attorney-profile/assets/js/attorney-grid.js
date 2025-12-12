( function ( blocks, element, components, i18n, editor ) {
const { __ } = i18n;
const { InspectorControls, useBlockProps } = editor;
const { PanelBody, SelectControl, RangeControl } = components;

blocks.registerBlockType( 'attorney-profile/attorney-grid', {
edit: ( props ) => {
const { attributes, setAttributes } = props;
const blockProps = useBlockProps();

return (
element.createElement(
element.Fragment,
null,
element.createElement(
InspectorControls,
null,
element.createElement(
PanelBody,
{ title: __( 'Settings', 'attorney-profile' ), initialOpen: true },
element.createElement( SelectControl, {
label: __( 'Layout', 'attorney-profile' ),
value: attributes.layoutStyle,
onChange: ( value ) => setAttributes( { layoutStyle: value } ),
options: [
{ label: __( 'Grid', 'attorney-profile' ), value: 'grid' },
{ label: __( 'Row', 'attorney-profile' ), value: 'row' },
],
} ),
element.createElement( RangeControl, {
label: __( 'Number of attorneys', 'attorney-profile' ),
value: attributes.postsToShow,
onChange: ( value ) => setAttributes( { postsToShow: value } ),
min: 1,
max: 12,
} )
)
),
element.createElement(
'div',
{ ...blockProps },
element.createElement( 'p', null, __( 'Attorney Grid preview will render on the front end.', 'attorney-profile' ) )
)
)
);
},
} );
} )( window.wp.blocks, window.wp.element, window.wp.components, window.wp.i18n, window.wp.blockEditor );
