(function (window) {

    function local() {
        var modals = {};

        modals.closebtn = function (that) {
            var element = that.parentNode.parentNode;
            element.setAttribute('visible', false)
            element.classList.remove('show', setTimeout(function () {
                element.parentNode.classList.remove('visible', setTimeout(function () {
                    element.parentNode.remove()
                }, 700))
            }, 0))

        },

            modals.oncall = function (that, back) {
                callback
                modals.closebtn(that)
            },

            modals.open = function (args) {

                var obj = args;
                if (obj === undefined && obj === null && (typeof obj) !== 'object') { throw Error('undefined object method'); }

                var type = obj.type;
                if (type === undefined && (typeof type) !== 'string') { throw Error('type must be define string'); }
                if (type !== 'modal' && type !== 'dialog') { throw Error('type must be declare to modal or dialog'); }

                var context = obj.context;
                if (context === undefined && (typeof context) !== 'object') { throw Error('context must be define as object'); }
                
                var text = obj.context.text;
                if (text === undefined && (typeof text) !== 'string' && text === null) { throw Error(text + 'must be declare as string'); }
                
                var message = obj.context.message;
                if (message !== undefined && (typeof message) !== 'string' && message === null) { throw Error('message must be define as string'); }

                if (obj.options) {
                    var options = obj.options;
                    if ((typeof options) !== 'object') {
                        throw Error('options must be declare as object');
                    } else {

                        var content = obj.options.content;
                        if (content !== undefined && (typeof content) !== 'object') {

                            throw Error('content must be declare as object');
                        } else {

                            var html = obj.options.content.html;
                        }

                        var animate = obj.options.animate === undefined ? 'popUp' : obj.options.animate;
                        if ((typeof animate) !== 'string') { throw Error('animate must be declare as string'); }
                        if (animate !== 'puchUp' && animate !== 'popUp') { throw Error('animate must be declare to puchUp or puchUp'); }

                        var delay = obj.options.delay === undefined ? 700 : obj.options.delay;
                        if (typeof (delay) !== 'number') { throw Error('delay must be declare as integer'); }
                        
                        var callafter = obj.options.callback;
                        if (callafter !== undefined || typeof callafter === 'function') { throw Error('callback must be declare as function'); }
                    }

                }


                var element = document.createElement('div');
                element.classList.add(type);
                element.setAttribute('row', type);
                element.setAttribute('visible', true);
                element.setAttribute('animate', animate);

                var header = document.createElement('div');
                header.classList.add(type + '-header');
                var txt = document.createElement('h5');
                txt.classList.add(type + '-title');
                txt.innerText = obj.context.text;

                header.appendChild(txt);

                var body = document.createElement('div');
                body.classList.add(type + '-body');
                if (message === undefined) {
                    if (html === undefined) {
                        throw Error('You must be declare messeage object or html elements');
                    } else {
                        body.innerHTML = html;
                    }
                } else {
                    body.innerHTML = '<p>' + message + '<p>';
                }

                var footer = document.createElement('div');
                footer.classList.add(type + '-footer');
                var close = document.createElement('button');
                close.classList.add('btn');
                close.classList.add('btn-dark');
                close.classList.add('btn-modal');
                close.setAttribute('type', 'button');
                close.setAttribute('onclick', 'modals.closebtn(this)');
                close.innerText = 'close';
                var done = document.createElement('button');
                done.classList.add('btn');
                done.classList.add('btn-success');
                done.classList.add('btn-modal');
                done.setAttribute('type', 'button');
                if (callafter) {
                    done.setAttribute('onclick', 'modals.oncall(callafter, this)');
                }
                done.innerText = 'done';

                footer.appendChild(close);
                footer.appendChild(done);

                element.appendChild(header);
                element.appendChild(body);
                element.appendChild(footer);


                var row = document.createElement('div');
                row.setAttribute('id', 'modal');
                document.body.appendChild(row, setTimeout(function () {
                    row.appendChild(element, setTimeout(function () {
                        row.classList.add('visible')
                        element.classList.add('show')
                    }, delay))
                }, 0))

            }

        return modals;
    }

    if (typeof (window) === 'undefined') {
        throw Error('modals library can\'t declare')
    }
    if (typeof (window.modals) === 'object') {
        if (window.modals != local()) {
            window.modals != local()
        }
    } else {
        window.modals = local();
    }

}(window));