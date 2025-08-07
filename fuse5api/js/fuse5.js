function Fuse5Service() {
    this.service = {};
    this.service.params = {};
    this.service.identifier = {};
    
    this.SetCall = function (call) {
        this.service.call = call;
    }
    
    this.SetParam = function (param, value) {
        this.service.params[param] = value;
    }
    
    this.SetIdentifier = function (indentifier, value) {
        this.service.identifier[indentifier] = value;
    }
}

function Fuse5Data(serviceArray, token) {
	token = typeof token !== "undefined" ? token : ""; //default token to empty string
    return {services: serviceArray, token: token};
}