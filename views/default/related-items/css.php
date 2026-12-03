.elgg-related-items {
	border-top: 1px solid #777;
	margin-top: 10px;
	padding-block: 11px;
}

.elgg-related-items-title {
	display: inline-block;
	font-size: 1.4em;
}

/* Retired selectors from the previous card markup.
.elgg-related-tags {
	position: absolute;
	bottom: 0;
}

.elgg-related-items-title-icon {
	width: 32px;
	height: 32px;
	display: inline-block;
	vertical-align: bottom;
	margin-left: 10px;
}
*/

.elgg-related-items-all-link {
	float: right;
}

.elgg-related-items-list {
	display: grid;
	grid-template-columns: repeat(var(--related-items-columns, 1), minmax(0, 1fr));
	gap: 12px;
	padding-top: 1em;
}

.elgg-related-item {
	position: relative;
	border-radius: 4px;
	padding: 4px 6px;
	overflow-wrap: anywhere;
}

.elgg-related-item:hover,
.elgg-related-item:focus-within {
	background-color: #eee;
}

.elgg-related-item-link {
	font-weight: bold;
}

.elgg-related-item-link::after {
	content: '';
	position: absolute;
	inset: 0;
}

.elgg-related-item-tags a {
	position: relative;
}

.elgg-related-item-subtype {
	text-align: right;
}

.elgg-related-item-icon-holder {
	float: right;
	width: 15%;
	margin-inline-start: 5px;
}

.elgg-related-item-icon {
	width: 100%;
	height: auto;
}

<?php if (elgg_get_plugin_setting('media_query', 'related-items') === 'yes') : ?>
	@media only screen and (max-width: 575px) {
		.elgg-related-items-list {
			grid-template-columns: minmax(0, 1fr);
		}
	}
<?php endif; ?>
