
function checkChangeValues(obj)
{

	var changed = false;
	var contid = obj.attr('contid');
	// console.log('checkChangeValues ' + contid);
	var need = $('[id=' + contid + '-need]').val();
	let needs = [];
	if(need){
		needs = JSON.parse(need);
	}
	var data = $('[id=' + contid + '-data]').val();
	let datas = [];
	if(data){
		datas = JSON.parse(data);
		// console.log(datas);
	}
	if($('[id=add-item]').length > 0){
		var changed = true;
		// console.log('add-item');
	}

	$.each($('[class=values]'), function(index, value) {
		var obj = $(value);
		var term = obj.find('[data-term]').data("term");
		var values = obj.find('[data-value-key="@value"]');
		let AllValues = [];
		var keys = '%' + term + 'S%';
		keys = keys.toUpperCase();
		$.each(values, function(k, v){
			var val = $(v).val();
			var key = '%' + term + '_' + k + '%';
			key = key.toUpperCase();
			if(val){
				if(needs && (key in needs || keys in needs)){
					if(!datas || datas[key] !== val){
						// console.log('value changed - ' + key);
						changed = true;
					}
				}
			}
		});
	});
	
	if(needs && '%ITEMSETS%' in needs){
		let AllItemSets = [];
		$.each($('#item-sets'), function(index, value) {
			var obj = $(value);
			var values = obj.find('[data-row-key="child-search"]');
			$.each(values, function(k, v) {
				var val = $(v).find('span[class="tablesaw-cell-content"]').text();
				if(val){
					AllItemSets[k] = val
				}else{
					var val = $(v).text();
					if(val){
						AllItemSets[k] = val
					}
				}
				// console.log('ItemSets - ' + val);
			});
		});
		if((datas.length !== 0 && ('%ITEMSETS%' in datas) && AllItemSets.length !== 0 && datas['%ITEMSETS%'] !== AllItemSets.join(', ')) || (datas.length === 0 || !('%ITEMSETS%' in datas) || AllItemSets.length === 0)){
			// console.log('ItemSets changed');
			changed = true;
		}
	}
		
	if(needs && '%SITES%' in needs){
		let AllItemSite = [];
		$.each($('#sites'), function(index, value) {
			var obj = $(value);
			var values = obj.find('[data-row-key="child-search"]');
			$.each(values, function(k, v) {
				var val = $(v).find('span[class="tablesaw-cell-content"]').text();
				if(val){
					AllItemSite[k] = val
				}else{
					var val = $(v).text();
					if(val){
						AllItemSite[k] = val
					}
				}
			});
		});
		if((datas.length !== 0 && ('%SITES%' in datas) && AllItemSite.length !== 0 && datas['%SITES%'] !== AllItemSite.join(', ')) || (datas.length === 0 || !('%SITES%' in datas) || AllItemSite.length === 0)){
			// console.log('ItemSit changed');
			changed = true;
		}
	}
	return changed;
	
}

function preparePropertiesValues(needs)
{
	
	// var contid = obj.attr('contid');
	// console.log('preparePropertiesValues-' + contid);
	// var need = $('[id=' + contid + '-need]').val();
	// if(need){
		// var needs = JSON.parse(need);
		// console.log(needs);
	// }
	// var data = $('[id=' + contid + '-data]').val();
	// if(data){
		// var datas = JSON.parse(data);
		// console.log(datas);
	// }
	let PropertiesValues = [];
	// var changed = checkChangeValues(obj);
	// var isAddItem = $('[id=add-item]');
	// if(isAddItem.length > 0){
	// 	var changed = true;
	// }

	$.each($('[class=values]'), function(index, value) {
		var obj = $(value);
		var term = obj.find('[data-term]').data("term");
		var values = obj.find('[data-value-key="@value"]');
		let AllValues = [];
		var keys = '%' + term + 'S%';
		keys = keys.toUpperCase();
		$.each(values, function(k, v){
			var val = $(v).val();
			var key = '%' + term + '_' + k + '%';
			key = key.toUpperCase();
			if(val){
				if(needs && (key in needs || keys in needs)){
					// if(changed){
						PropertiesValues[key] = val;
						AllValues[k] = val;
						// changed = true;
					// }
				}
			}
		});
		if(AllValues.length !== 0){
			PropertiesValues[keys] = AllValues.join(', ');
		}
	});
	
	if(needs && '%ITEMSETS%' in needs){
		let AllItemSets = [];
		$.each($('#item-sets'), function(index, value) {
			var obj = $(value);
			// console.log(obj);
			var values = obj.find('[data-row-key="child-search"]');
			// console.log(values);
			$.each(values, function(k, v) {
				var val = $(v).find('span[class="tablesaw-cell-content"]').text();
				// console.log(v);
				if(val){
					AllItemSets[k] = val
				}else{
					var val = $(v).text();
				// 	var val = $(v).find('span[class="tablesaw-cell-content"]').text();
					if(val){
						AllItemSets[k] = val
					}
				}
				// console.log(val);
			});
		});
		// if(AllItemSets.length !== 0 && (changed || !datas || datas['%ITEMSETS%'] !== AllItemSets.join(', '))){
		if(AllItemSets.length !== 0){
			PropertiesValues['%ITEMSETS%'] = AllItemSets.join(', ');
			// changed = true;
		}
	}
		
	if(needs && '%SITES%' in needs){
		let AllItemSite = [];
		$.each($('#sites'), function(index, value) {
			var obj = $(value);
			var values = obj.find('[data-row-key="child-search"]');
			$.each(values, function(k, v) {
							var val = $(v).find('span[class="tablesaw-cell-content"]').text();
				// console.log(v);
				if(val){
					AllItemSite[k] = val
				}else{
					var val = $(v).text();
				// 	var val = $(v).find('span[class="tablesaw-cell-content"]').text();
					if(val){
						AllItemSite[k] = val
					}
				}
				// console.log(val);
			});
		});
		// if(AllItemSite.length !== 0 && (changed || !datas || datas['%SITES%'] !== AllItemSite.join(', '))){
		if(AllItemSite.length !== 0){
			PropertiesValues['%SITES%'] = AllItemSite.join(', ');
			// changed = true;
		}
	}
	
	// if(changed){
		// var date = new Date();
		// date.setTime( date.getTime() + date.getTimezoneOffset()*(-60000) );
		// PropertiesValues['%TIMESTAMP%'] = date.getTime();
		// PropertiesValues['%DATE%'] = date.toISOString().substring(0,10);
		// PropertiesValues['%TIME%'] = date.toISOString().substring(11,19);
		PropertiesValues['%TIMESTAMP%'] = $('[id=PropertiesValuesTIMESTAMP]').val();
		PropertiesValues['%DATE%'] = $('[id=PropertiesValuesDATE]').val();
		PropertiesValues['%TIME%'] = $('[id=PropertiesValuesTIME]').val();
	// }
	return PropertiesValues;
	
}

function prepareContract(obj)
{
	
	var contid = obj.attr('contid');
	var tplwd = obj.find('#template-wait-data').html();
	var requiredagree = $('[id=' + contid + '-required]').val();
	var need = $('[id=' + contid + '-need]').val();
	var data = $('[id=' + contid + '-data]').val();
	let PropertiesValues = [];

	// console.log('prepareContract-' + contid);

	if(data){
		var datas = JSON.parse(data);
		// console.log(datas);
	}
	let needPropVal = [];
	if(need){
		var needs = JSON.parse(need);
		// console.log(needs);

		PropertiesValues = preparePropertiesValues(needs);

		let i = 0;
		for (var key in needs) {
			if((PropertiesValues && key in PropertiesValues) || (datas && key in datas)){
			}else{
				needPropVal[i] = needs[key];
				++i;
			}
		}
		if(!jQuery.isEmptyObject(needPropVal)){
			obj.find('div[id=contract_content]').html(tplwd);
			$('[id=' + contid + '-needsdata]').html(needPropVal.join(', '));
		}
	// }else{
		// var needs = False;
	}
	if(!jQuery.isEmptyObject(PropertiesValues)){
		$('[id=' + contid + '-data]').val(JSON.stringify(Object.assign({}, PropertiesValues)));
		// Change = true;
		datas = PropertiesValues;
	}
	if(jQuery.isEmptyObject(needPropVal)){
		obj.find('[id=reconciliation]').removeClass('hidden');
		obj.find('[id=reconciliation]').find('input').prop('checked', false);
		$('[id=' + contid + '-signed]').html('');
		var cont = obj.find('#original').html();
		for (var key in datas) {
			cont = cont.replace( key, datas[key] ); 
		}
		obj.find('[id=contract_content]').html(cont);
	}
	
};

function checkRequireAgree()
{
	
	let requireagree = [];
	let ri = 0;
	$.each($('[id=contract]'), function(index, value) {
		var obj = $(this);
		var contid = obj.attr('contid');
		var required = $('[id=' + contid + '-required]').val();
		if(required == 1){
			var reconciliation = obj.find('[id=reconciliation]').find('input:checked').attr('value');
			if(reconciliation !== 'agree'){
				requireagree[ri] = contid;
				++ri;
			}
		}
	});
	if(requireagree.length == 0){
		$('[id=send_to_review]').prop( "disabled", false );
	}else{
		$('[id=send_to_review]').prop( "disabled", true );
	}
	
};

$(document).ready(function() {

	$('#contracts-label').click(function(event) {
		// console.log('contracts-label-click');
		$.each($('[id=contract]'), function(index, value) {
			var obj = $(this);
			// var ccont = obj.find('textarea[id=contract_content]').text();
			// var rcont = obj.find('[id=reconciliation]').find('input:checked');

			if(checkChangeValues(obj)){
				// PropertiesValues = preparePropertiesValues(obj);
				// console.log(PropertiesValues);
			// if(rcont.length === 0){
				// prepareContract(obj, PropertiesValues, true);
			// }else{
				prepareContract(obj);
			// }
			}
			checkRequireAgree();
		});
	});

	$('[id=request-data]').click(function(event) {
		// console.log('request-data-click');
		var rel = $(this).attr('rel');
		var obj = $('[contid="' + rel + '"]');
		obj.find('[id=reconciliation]').addClass('hidden');
		obj.find('[id=reconciliation]').find('input').prop('checked', false);
		// PropertiesValues = preparePropertiesValues(obj);
		prepareContract(obj);
		checkRequireAgree();
	});
	
	$('[id=contract]').on('change', '#reconciliation', function(event) {
		checkRequireAgree();
	});
	
	checkRequireAgree();

	$('[id=send_to_review]').on('change', function() {
		if ($(this).is(':checked')) {
			$('[name=add-item-submit-draft]').addClass('hidden');
			$('[name=add-item-submit]').removeClass('hidden');
		} else {
			$('[name=add-item-submit]').addClass('hidden');
			$('[name=add-item-submit-draft]').removeClass('hidden');
		}
	});
	
});
