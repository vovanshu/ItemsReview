CKEDITOR.plugins.add('addAutoText', {
    icons: 'TextField',
    init: function(editor) {
        editor.addCommand('addAutoTextDialog', {
            exec: function(editor) {
				CKEDITOR.dialog.add('addAutoTextDialog', function(editor) {
					function createWidths(N) {
						let newArr = [];
						for (let i = 1; i < N; i++) {
							newArr.push("50px");
						}
						return newArr;
					}
					let ListEAT = [];
					for(var key in ListElemetnsAutoText){
						ListEAT.push({
							type: "hbox",
							align: "top",
							widths: createWidths(ListElemetnsAutoText[key].length),
							children:
								ListElemetnsAutoText[key].map(function(fragment) {
									return {
										type: 'button',
										id: fragment.label,
										class: 'auto-text-elemnts',
										label: fragment.label,
										onClick: function() {
											editor.insertHtml(fragment.value);
											this.getDialog().hide();
										}
									};
								})
						});
					}
					return {
						title: labelListElemetnsAutoText,
						minWidth: 400,
						minHeight: 200,
						buttons: [CKEDITOR.dialog.cancelButton],
						contents: [
							{
								id: 'tab-basic',
								label: labelListElemetnsAutoText,
								elements: ListEAT
							}
						]
					};
				});
				editor.openDialog('addAutoTextDialog');
            }
        });

        editor.ui.addButton('addAutoText', {
			icon: 'TextField',
            label: labelListElemetnsAutoText,
            command: 'addAutoTextDialog',
            toolbar: 'insert'
        });
    }
});

//CKEDITOR.config.customConfig = '/modules/ItemsReview/asset/js/ckeditor-config.js';
CKEDITOR.config.customConfig = '';
CKEDITOR.config.language = 'uk';

CKEDITOR.config.extraPlugins = [
	'removeformat',
	'justify',
	'find',
	'colorbutton',
	'font',
	'addAutoText'
];

CKEDITOR.config.toolbarGroups = [
	{ name: 'document',	   groups: [ 'mode', 'document', 'doctools' ] },
	{ name: 'clipboard',   groups: [ 'clipboard', 'undo' ] },
	{ name: 'editing',     groups: [ 'find', 'selection' ] },
	{ name: 'links' },
	{ name: 'insert' },
	{ name: 'tools' },
	{ name: 'about' },
	'/',
	{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
	{ name: 'paragraph',   groups: [ 'list', 'indent', 'align' ] },
	{ name: 'styles' },
	{ name: 'colors' },
];

CKEDITOR.on('instanceCreated', function(event) {
	var editor = event.editor,
	element = editor.element;
	editor.on('change', function() {
		let RequiredInputs = [];
		var content = editor.getData();
		for(var key in ListElemetnsAutoText){
			ListElemetnsAutoText[key].map(function(fragment) {
				if(content.indexOf(fragment.value) !==-1){
					RequiredInputs[fragment.value] = fragment.label;
				}
			});
		}
		var RequiredInputsStr = JSON.stringify(Object.assign({}, RequiredInputs));
		$('div#required_inputs').html(RequiredInputsStr);
		$('input#required_inputs').val(RequiredInputsStr);
		//console.log(RequiredInputs);
		//console.log(RequiredInputsStr);
	});
 });
