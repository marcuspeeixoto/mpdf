function js_OpenJanelaIframe(
    aondeJanela,
    nomeJanela,
    arquivoJanela,
    tituloJanela,
    mostraJanela,
    topoJanela,
    leftJanela,
    widthJanela,
    heigthJanela
){
  if (aondeJanela) {
    aondeJanela = aondeJanela.replace('top.', 'CurrentWindow.');
  }

  var margin = {top : 20, left : 10};
  if(mostraJanela==undefined){
    mostraJanela = true;
  }
  
  if(topoJanela==undefined){
    topoJanela = '20';
  }
  
  if(leftJanela==undefined){
    leftJanela = '0';
  }
  
  if(widthJanela==undefined){
    widthJanela =  CurrentWindow.corpo.innerWidth - margin.left;
  }

  if(heigthJanela==undefined){
    heigthJanela = CurrentWindow.corpo.innerHeight - margin.top;
  }

  if( document.getElementById('Jan'+nomeJanela) != null ){
    var executa = (aondeJanela!=""?aondeJanela+".":"")+nomeJanela+".jan.location.href = '"+arquivoJanela+"'";
        executa = eval(executa);
  }else{
    var executa = (aondeJanela!=""?aondeJanela+".":"")+"criaJanela('"+nomeJanela+"','"+arquivoJanela+"','"+tituloJanela+"',"+mostraJanela+","+topoJanela+","+leftJanela+","+widthJanela+","+heigthJanela+")";
        executa = eval(executa);

  }

  var oJanela = executa;
  if(mostraJanela==true){
    let executa = (aondeJanela!=""?aondeJanela+".":"")+nomeJanela+".mostraMsg(0,'white',"+widthJanela+","+heigthJanela+",0,0);";
        executa += (aondeJanela!=""?aondeJanela+".":"")+nomeJanela+".show();";
        executa += (aondeJanela!=""?aondeJanela+".":"")+nomeJanela+".focus();";
        executa = eval(executa);

  }

  return oJanela;
}

function janela(janP,cFt,Iframe) {
  this.moldura    = janP;
  this.jan        = Iframe;
  this.janFrame   = Iframe.frameElement;
  this.nomeJanela = janP.id.substr(3);
  this.titulo     = new String(cFt.firstElementChild.innerHTML);
  this.onJanHide  = null;
  document.cookie = "modulo=" + janP.id;
  netscape        = navigator.appName == "Netscape" ? 1 : 0;

  if( typeof(JANS)=="undefined" ) {
    JANS         = new Array();
    JANS.isModal = 0;
  } else {
    for(var i = 0;i < JANS.length;i++) {
      JANS[i].guardaCorFundoTitulo = JANS[i].corFundoTitulo;
      JANS[i].setCorFundoTitulo("#F5FFFB");
    }
  }

  JANS[this.nomeJanela] = this;
  JANS.push(this);
  this.posX                   = janP.style.left;
  this.posY                   = janP.style.top;
  this.largura                = janP.style.width;
  this.altura                 = janP.style.height;
  this.corFundoTitulo         = cFt.style.backgroundColor;
  this.corTitulo              = cFt.firstElementChild.style.color;
  this.fonteTitulo            = cFt.firstElementChild.style.fontFamily;
  this.tamTitulo              = cFt.firstElementChild.style.fontSize;
  this.titulo                 = new String(cFt.firstElementChild.innerHTML);
  janela.prototype.setTarget             = this.setTarget             = setTarget;
  janela.prototype.setTitulo             = this.setTitulo             = setTitulo;
  janela.prototype.setCorFundoTitulo     = this.setCorFundoTitulo     = setCorFundoTitulo;
  janela.prototype.setCorTitulo          = this.setCorTitulo          = setCorTitulo;
  janela.prototype.setFonteTitulo        = this.setFonteTitulo        = setFonteTitulo;
  janela.prototype.setTamTitulo          = this.setTamTitulo          = setTamTitulo;
  janela.prototype.setPosX               = this.setPosX               = setPosX;
  janela.prototype.setLargura            = this.setLargura            = setLargura;
  janela.prototype.setAltura             = this.setAltura             = setAltura;
  janela.prototype.setPosY               = this.setPosY               = setPosY;
  janela.prototype.setModal              = this.setModal              = setModal;
  janela.prototype.setNoModal            = this.setNoModal            = setNoModal;
  janela.prototype.show                  = this.show                  = show;
  janela.prototype.focus                 = this.focus                 = focus;
  janela.prototype.hide                  = this.hide                  = hide;
  janela.prototype.limpaTela             = this.limpaTela             = limpaTela;
  janela.prototype.mostraMsg             = this.mostraMsg             = mostraMsg;
  janela.prototype.setJanBotoes          = this.setJanBotoes          = setJanBotoes;
  janela.prototype.liberarJanBTMaximizar = this.liberarJanBTMaximizar = liberarJanBTMaximizar;
  janela.prototype.liberarJanBTFechar    = this.liberarJanBTFechar    = liberarJanBTFechar;

  function setTarget() {
    var args = setTarget.arguments;
    var F = (typeof(args[0])=="undefined" || args[0]=="")?"form1":args[0];
    document.forms[F].target = Iframe.name;
  }

  function setTitulo(t) {
    cFt.firstElementChild.innerHTML = '&nbsp;' + t;
    this.titulo = new String('&nbsp;' + t);
  }

  function setCorFundoTitulo(cor) {
    cFt.style.backgroundColor = cor;
    this.corFundoTitulo = cor;
  }

  function setCorTitulo(cor) {
    cFt.firstElementChild.style.color = cor;
    this.corTitulo = cor;
  }

  function setFonteTitulo(f) {
    cFt.firstElementChild.style.fontFamily = f;
    this.fonteTitulo = f;
  }

  function setTamTitulo(t) {
    cFt.firstElementChild.style.fontSize = t;
    this.tamTitulo = t;
  }

  function setPosX(pos) {
    janP.style.left = pos;
    this.posX = pos;
  }

  function setPosY(pos) {
    if(typeof(pos)!='undefined' && pos<20){
      pos = 20;
    }
    janP.style.top = pos;
    this.posY = pos;
  }

  function setLargura(l) {
    janP.style.width = l;
    this.largura = l;
  }

  function setAltura(a) {
    janP.style.height = a;
    this.altura = a;
  }

  function focus() {
    janP.style.zIndex = Zindex++;
  }

  function show() {
    empilhaJanelas(this.nomeJanela);
    
    if(JANS.length > 1){
      JANS[JANS.length-2].setCorFundoTitulo("#F5FFFB");
    }

    if(JANS[this.nomeJanela].GuardaAlt) {
      setAltura(JANS[this.nomeJanela].GuardaAlt);
      setLargura(JANS[this.nomeJanela].GuardaLar);
      setPosX(JANS[this.nomeJanela].GuardaPoX);
      setPosY(JANS[this.nomeJanela].GuardaPoY);
    }
    janP.style.display = 'block';
  }

  function hide() {
    var aux = JANS[JANS.length-1];
    for(var i = JANS.length-1;i > 0;i--) {
      JANS[i] = JANS[i - 1];
    }
    JANS[0] = aux;
    JANS[JANS.length-1].setCorFundoTitulo("#316648");
    janP.style.display = 'none';
    JANS[this.nomeJanela].GuardaAlt = this.altura;
    JANS[this.nomeJanela].GuardaLar = this.largura;
    JANS[this.nomeJanela].GuardaPoX = this.posX;
    JANS[this.nomeJanela].GuardaPoY = this.posY;
  }

  function procuraNo(obj,nome) {
    nome = nome.toUpperCase();
    if(obj.childNodes.length > 0) {
      for(var i = 0;i < obj.childNodes.length;i++) {
        if(obj.childNodes[i].nodeName == nome) {
          try {
            ObjRet = obj.childNodes[i];
          } catch(e) {}
          return true;
        }
        procuraNo(obj.childNodes[i],nome);
      }
    }
  }
  
  function limpaTela() {
    procuraNo(Iframe.document,"body");
    corpo = ObjRet;
    var documento = corpo.childNodes;
    do {
      for(var i = 0;i < documento.length;i++) {
        corpo.removeChild(documento[i]);
      }
    } while(documento.length != 0);
  }

  function mostraMsg() {
    var args = mostraMsg.arguments;
    var msg  = (typeof(args[0])=="undefined" || args[0]=="")?"Processando...":args[0];
    var cor  = (typeof(args[1])=="undefined" || args[1]=="")?"white":args[1];
    var Larg = (typeof(args[2])=="undefined" || args[2]=="")?this.moldura.style.width:args[2];
    var Alt  = (typeof(args[3])=="undefined" || args[3]=="")?this.moldura.style.height:args[3];
    var PosX = (typeof(args[4])=="undefined" || args[4]=="")?"0":args[4];
    var PosY = (typeof(args[5])=="undefined" || args[5]=="")?"0":args[5];

    if(elem = document.getElementById("mensagem")){
      elem.parentNode.removeChild(elem);
    }
    
    var camada = Iframe.document.createElement("DIV");
    camada.setAttribute("id","mensagem");

    procuraNo(Iframe.document,"body");

    try {
      ObjRet.appendChild(camada);

      var elem = Iframe.document.getElementById("mensagem");
      elem.innerHTML = "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='" + Larg + "' height='" + Alt + "' align='center' valign='middle'><strong>" + msg + "</strong></td></tr></table>";
      elem.style.backgroundColor = cor;
      elem.style.layerBackgroundColor = cor;
      elem.style.position = "absolute";
      elem.style.left = "0px";
      elem.style.top = "0px";
      elem.style.zIndex = "100";
      elem.style.visibility = 'visible';
      elem.style.width = Larg;
      elem.style.height = Alt;
    } catch(e) {
    }
  }

  function setJanBotoes(str) {
    var s          = new String(str);
    var img1       = cFt.childNodes[1].childNodes[0];
    var img2       = cFt.childNodes[1].childNodes[1];
    var img3       = cFt.childNodes[1].childNodes[2];
    this.btnFechar = img3;

    kp       = 0x4;
    m        = kp & s;
    kp     >>= 1;
    img1.src = m ?  BASE_URL + "/public/assets/images/jan_mini_on.png" : BASE_URL + "/public/assets/images/jan_mini_off.png";
    m        = kp & s;
    kp     >>= 1;
    img2.src = m ? BASE_URL + "/public/assets/images/jan_max_on.png" : BASE_URL + "/public/assets/images/jan_max_off.png";

    m        = kp & s;
    kp     >>= 1;
    img3.src = m ? BASE_URL + "/public/assets/images/jan_fechar_on.png" : BASE_URL + "/public/assets/images/jan_fechar_off.png";
  }

  function liberarJanBTMinimizar(liberar){
    var img1 = cFt.childNodes[1].childNodes[0];
    if(liberar == true){
      img1.src   = BASE_URL + "/public/assets/images/jan_mini_on.png";
      img1.title = "Minimizar";
    }else{
      img1.src   = BASE_URL + "/public/assets/images/jan_mini_off.png";
      img1.title = "Minimizar desabilitado";
    }
  }

  this.liberarJanBTMinimizar = liberarJanBTMinimizar;
  function liberarJanBTMaximizar(liberar){
    var img2 = cFt.childNodes[1].childNodes[1];
    if(liberar == true){
      img2.src   = BASE_URL + "/public/assets/images/jan_max_on.png";
      img2.title = "Maximizar";
    }else{
      img2.src   = BASE_URL + "/public/assets/images/jan_max_off.png";
      img2.title = "Maximizar desabilitado";
    }
  }

  function liberarJanBTFechar(liberar){
    var img3 = cFt.childNodes[1].childNodes[1];
    if(liberar == true){
      img3.src   = BASE_URL + "/public/assets/images/jan_fechar_on.png";
      img3.title = "Fechar";
    }else{
      img3.src   = BASE_URL + "/public/assets/images/jan_fechar_off.png";
      img3.title = "Fechar desabilitado";
      img3.onclick = function() { return false };
    }
  }

  function setModal() {
    JANS.isModal = 1;
  }
  function setNoModal() {
    JANS.isModal = 0;
  }
}

var engaged = false;
var offsetX = 0;
var offsetY = 0;
var Zindex = 5;

function js_dragIt(obj,evt) {
  evt = (evt) ? evt : (window.event) ? window.event : "";
  if(engaged) {
    var jAn = eval(obj);
    if (evt.pageX) {
      jAn.setPosX(evt.pageX - offsetX + "px");
      jAn.setPosY(evt.pageY - offsetY + "px");
    } else {
      jAn.setPosX(evt.clientX - offsetX + "px");
      jAn.setPosY(evt.clientY - offsetY + "px");
    }
    return false;
  }
}

function js_engage(obj,evt) {
  evt = evt || window.event || "SEM EVENTO";

  if(JANS.isModal == 1) {
    return false;
  }

  SetCookie("modulo", obj.id);

  engaged = true;

  obj.style.zIndex = Zindex++;

  empilhaJanelas(obj.id.substr(3));

  for(var i = 0;i < JANS.length - 1;i++) {
    JANS[i].guardaCorFundoTitulo = JANS[i].corFundoTitulo;
    JANS[i].setCorFundoTitulo("#F5FFFB");
  }

  JANS[obj.id.substr(3)].setCorFundoTitulo("#316648");

  if (evt.pageX) {
    offsetX = evt.pageX - obj.offsetLeft;
    offsetY = evt.pageY - obj.offsetTop;
  } else {
    offsetX = evt.offsetX - document.body.scrollLeft;
    offsetY = evt.offsetY - document.body.scrollTop;

    if (navigator.userAgent.indexOf("Win") == -1) {
      offsetX += document.body.scrollLeft;
      offsetY += document.body.scrollTop;
    }
  }
  return false;
}

function js_release(obj,evt) {
  evt = (evt) ? evt : (window.event) ? window.event : "";
  engaged = false;
}

function empilhaJanelas(nomeJan) {
  for(var i = 0;i < JANS.length;i++){
    if(JANS[i].nomeJanela == nomeJan) {
      var indice = i;
      aux = JANS[i];
      break;
    }
  }
  
  for(i = indice;i < JANS.length - 1;i++){
    JANS[i] = JANS[i+1];
    JANS[i] = aux;
  }

  if(typeof(pos)!='undefined' && pos<20){
    pos = 20;
  };
}

function js_MaximizarJan(img,cod) {
  if(JANS.isModal == 1)
    return false;
  var str = new String(img.src);
  if(str.indexOf("on") == -1)
    return false;
}

function js_MinimizarJan(img,JanElA) {
  var janela = eval(JanElA);
  if(JANS.isModal == 1){
    return false;
  }

  var str = new String(img.src);
  if(str.indexOf("on") == -1){
    return false;
  } else {
    if(janela.nomeJanela == JANS[JANS.length-1].nomeJanela) {
      JANS[JANS.length-1].guardaCorFundoTitulo = JANS[JANS.length-1].corFundoTitulo;
      JANS[JANS.length-1].setCorFundoTitulo("#F5FFFB");
      var aux = JANS[JANS.length-1];
      for(var i = JANS.length-1;i > 0;i--) {
        JANS[i] = JANS[i - 1];
      }
      JANS[0] = aux;
      JANS[JANS.length-1].setCorFundoTitulo("#316648");

    }
    str = new String(img.src);
    if(str.indexOf("max") == -1) {
      JanPosX = (typeof(JanPosX)=="undefined" || JanPosX=="")?1:JanPosX;
      JanPosY = (typeof(JanPosY)=="undefined" || JanPosY=="")?400:JanPosY;
      if(JanPosX >= 600) {
        JanPosX = 1;
        JanPosY = JanPosY - 27;
      }
      if(typeof(janela.px) == "undefined" && typeof(janela.py) == "undefined") {
        janela.px = JanPosX;
        janela.py = JanPosY;
        janela.Wi = janela.moldura.style.width;
        janela.Hi = janela.moldura.style.height;
        janela.Pl = janela.moldura.style.left;
        janela.Pt = janela.moldura.style.top;
        JanPosX += (janela.titulo.length * 5) + 52;
      }
      janela.setAltura(1);
      janela.setLargura(1);
      janela.setPosX(janela.px);
      janela.setPosY(janela.py);
      img.src = BASE_URL + '/public/assets/images/jan_max_on.png';
    } else {
      img.src = BASE_URL + '/public/assets/images/jan_mini_on.png';
      janela.setAltura(janela.Hi);
      janela.setLargura(janela.Wi);
      janela.setPosX(janela.Pl);
      janela.setPosY(janela.Pt);
      janela.focus();
      SetCookie("modulo",janela.nomeJanela);

      var aux = JANS[janela.nomeJanela];
      var j = 0;
      for(var i = 0;i < JANS.length;i++) {
        if(aux.nomeJanela != JANS[i].nomeJanela){
          JANS[j++] = JANS[i];
        }
      }

      if(JANS[JANS.length-2]){
        JANS[JANS.length-2].guardaCorFundoTitulo = JANS[JANS.length-2].corFundoTitulo;
        JANS[JANS.length-2].setCorFundoTitulo("#F5FFFB");
      }

      if(JANS[JANS.length-1]){
        JANS[JANS.length-1] = aux;
        JANS[JANS.length-1].setCorFundoTitulo("#316648");
      }
    }
  }
}

function js_FecharJan(iMgsSs,JanElAaX) {
  var StRrINNgs = new String(iMgsSs.src);
  if(StRrINNgs.indexOf("on") == -1){
    return false;
  } else {
    if(JANS.isModal == 1) {
      if(JANS[JANS.length-1].nomeJanela != this.nomeJanela){
        return false;
      }
    }
    var jAaneEllAa = eval(JanElAaX);
    if(jAaneEllAa.onJanHide != null) {
      eval(jAaneEllAa.onJanHide);
      return false;
    }
    jAaneEllAa.hide();
    return true;
  }
}

function criaJanela(nomeJan,arquivo,cabecalho,visivel,topo,esquerda,altura,largura) {
  var camada  = document.createElement("DIV");
  var tabela1 = document.createElement("TABLE");
  var tabela2 = document.createElement("TABLE");
  var quadro  = document.createElement("IFRAME");
  var img1    = document.createElement("IMG");
  this.img3   = document.createElement("IMG");

  img3.setAttribute("src", BASE_URL + "/public/assets/images/jan_fechar_on.png");
  img3.setAttribute("title","Fechar");
  img3.setAttribute("id","fechar"+nomeJan);
  img3.setAttribute("style", "margin-left: 2px; margin-right: 2px;");
  img3.setAttribute("border","0");

  img3.onclick = function() { js_FecharJan(this,nomeJan); };
  this.btnFechar = img3;

  img1.setAttribute("src", BASE_URL + "/public/assets/images/jan_mini_on.png");
  img1.setAttribute("title","Minimizar");
  img1.setAttribute("border","0");
  img1.setAttribute("id","minimizar"+nomeJan);

  img1.onclick = function() { js_MinimizarJan(this,nomeJan); };

  camada.setAttribute("id","Jan" + nomeJan);
  camada.setAttribute("class","DBJanelaIframe");
  camada.setAttribute("framename", "IF"+nomeJan);
  tabela1.setAttribute("cellSpacing",0);
  tabela1.setAttribute("cellPadding",2);
  tabela1.setAttribute("border",0);
  tabela1.setAttribute("width","100%");
  tabela1.setAttribute("height","100%");

  tabela1.style.borderColor = "#f0f0f0 #606060 #404040 #d0d0d0";
  tabela1.style.borderStyle = "solid";
  tabela1.style.borderWidth = "2px";

  tabela2.setAttribute("cellSpacing",0);
  tabela2.setAttribute("cellPadding",0);
  tabela2.setAttribute("border",0);
  tabela2.setAttribute("width","100%");

  quadro.setAttribute("frameBorder","1");
  quadro.setAttribute("height","100%");
  quadro.setAttribute("width","100%");
  quadro.setAttribute("id","IF" + nomeJan);
  quadro.setAttribute("name","IF" + nomeJan);
  quadro.setAttribute("scrolling","auto");

  var tab1Linha1 = tabela1.insertRow(0);
  var tab1Linha2 = tabela1.insertRow(1);
  var tab2Linha1 = tabela2.insertRow(0);

  var tab1Coluna1 = tab1Linha1.insertCell(0);
  var tab1Coluna2 = tab1Linha2.insertCell(0);
  var tab2Coluna1 = tab2Linha1.insertCell(0);
  var tab2Coluna2 = tab2Linha1.insertCell(1);

  tab2Linha1.setAttribute("id","CF" + nomeJan);
  tab2Linha1.style.backgroundColor = '#316648';
  tab1Linha1.style.backgroundColor = '#EBF3F0';
  tab2Coluna1.style.whiteSpace = "nowrap";
  tab2Coluna1.onmousedown = function(event) { js_engage(document.getElementById('Jan' + nomeJan),event);};
  tab2Coluna1.onmouseup = function(event) { js_release(document.getElementById('Jan' + nomeJan),event);};
  tab2Coluna1.onmousemove = function(event) { js_dragIt(nomeJan,event);};
  tab2Coluna1.onmouseout = function(event) { js_release(document.getElementById('Jan' + nomeJan),event);};
  tab2Coluna1.setAttribute("width","80%");

  tab2Coluna1.style.fontWeight = 'bold';
  tab2Coluna1.style.color = 'white';
  tab2Coluna1.className  = 'DBJanelaIframeTitulo';
  tab2Coluna1.style.fontFamily = 'Arial, Helvetica, sans-serif';
  tab2Coluna1.style.fontSize = '11px';
  tab2Coluna1.innerHTML =  (typeof(cabecalho)=="undefined" || cabecalho=="")?'&nbsp; Contass TI LTDA':('&nbsp;' + cabecalho);

  tab2Coluna1.setAttribute("nowrap","1");
  tab2Coluna2.setAttribute("nowrap","1");
  tab2Coluna2.setAttribute("width","20%");
  tab2Coluna2.setAttribute("align","right");
  tab2Coluna2.setAttribute("valign","middle");

  tab1Coluna2.setAttribute("width","100%");
  tab1Coluna2.setAttribute("height","100%");
  camada.style.backgroundColor      = "#EBF3F0";
  camada.style.layerBackgroundColor = "#EBF3F0";
  camada.style.border               = "0px outset #666666";
  camada.style.position             = "absolute";
  camada.style.left                 = esquerda;
  camada.style.top                  = topo;
  camada.style.zIndex               = "100";
  camada.style.display              = 'none';
  camada.style.width                = altura;
  camada.style.height               = largura;
  tab2Coluna2.appendChild(img1);
  tab2Coluna2.appendChild(img3);
  tab1Coluna1.appendChild(tabela2);
  tab1Coluna2.appendChild(quadro);
  camada.appendChild(tabela1);
  document.body.appendChild(camada);

  eval(nomeJan + " = new janela(document.getElementById('Jan" + nomeJan + "'),document.getElementById('CF" + nomeJan + "'),IF" + nomeJan + ")");
  document.getElementById('IF' + nomeJan).src = arquivo;

  eval(nomeJan + ".focus()");
  return eval(nomeJan);
}

function getCookieVal (offset) {
  var endstr = document.cookie.indexOf (";", offset);
  if (endstr == -1){
    endstr = document.cookie.length;
  }

  return unescape(document.cookie.substring(offset, endstr));
}

function FixCookieDate (date) {
  var base = new Date(0);
  var skew = base.getTime();
  if (skew > 0){
    date.setTime (date.getTime() - skew);
  }
}

function GetCookie (name) {
  var arg = name + "=";
  var alen = arg.length;
  var clen = document.cookie.length;
  var i = 0;
  while (i < clen) {
    var j = i + alen;
    if (document.cookie.substring(i, j) == arg){
      return getCookieVal (j);
    }
    i = document.cookie.indexOf(" ", i) + 1;
    if (i == 0) break;
  }
  return null;
}

function SetCookie (name,value,expires,path,domain,secure) {
  document.cookie = name + "=" + escape (value) +
    ((expires) ? "; expires=" + expires.toGMTString() : "") +
    ((path) ? "; path=" + path : "") +
    ((domain) ? "; domain=" + domain : "") +
    ((secure) ? "; secure" : "");
}

function DeleteCookie (name,path,domain) {
  if (GetCookie(name)) {
    document.cookie = name + "=" +
      ((path) ? "; path=" + path : "") +
      ((domain) ? "; domain=" + domain : "") +
      "; expires=Thu, 01-Jan-70 00:00:01 GMT";
  }
}

var engaged = false
var offsetX = 0
var offsetY = 0
var Zindex = 5;

function js_dragIt(obj,evt) {
  evt = (evt) ? evt : (window.event) ? window.event : "";
  if (engaged) {
    if (evt.pageX) {
      obj.style.left = evt.pageX - offsetX + "px";
      obj.style.top = evt.pageY - offsetY + "px";
    } else {
      obj.style.left = evt.clientX - offsetX + "px";
      obj.style.top = evt.clientY - offsetY + "px";
    }
    return false;
  }
}
function js_engage(obj,evt) {
  evt = (evt) ? evt : (window.event) ? window.event : "SEM EVENTO";
  if(JANS.isModal == 1){
    return false;
  }

  SetCookie("modulo",obj.id);

  engaged = true;
  obj.style.zIndex = Zindex++;

  empilhaJanelas(obj.id.substr(3));

  for(var i = 0;i < JANS.length - 1;i++) {
    JANS[i].guardaCorFundoTitulo = JANS[i].corFundoTitulo;
    JANS[i].setCorFundoTitulo("#F5FFFB");
  }

  JANS[obj.id.substr(3)].setCorFundoTitulo("#316648");

  if (evt.pageX) {
    offsetX = evt.pageX - obj.offsetLeft;
    offsetY = evt.pageY - obj.offsetTop;
  } else {
    offsetX = evt.offsetX - document.body.scrollLeft;
    offsetY = evt.offsetY - document.body.scrollTop;
    if (navigator.userAgent.indexOf("Win") == -1) {
      offsetX += document.body.scrollLeft;
      offsetY += document.body.scrollTop;
    }
  }
  return false;
}

function js_release(obj,evt) {
  evt = (evt) ? evt : (window.event) ? window.event : "";
  engaged = false;
}

function empilhaJanelas(nomeJan) {
  for(var i = 0;i < JANS.length;i++){
    if(JANS[i].nomeJanela == nomeJan) {
      var indice = i;
      aux = JANS[i];
      break;
    }
  }
    
  for(i = indice;i < JANS.length - 1;i++){
    JANS[i] = JANS[i+1];
  }

  JANS[i] = aux
  if(typeof(pos)!='undefined' && pos<20){
    pos = 20;
  };
}

function js_MaximizarJan(img,cod) {
  if(JANS.isModal == 1){
    return false;
  }

  var str = new String(img.src);
  if(str.indexOf("on") == -1){
    return false;
  } else {
    alert("Not implemented Yet");
  }
}

function js_MinimizarJan(img,JanElA) {
  var janela = eval(JanElA);
  if(JANS.isModal == 1){
    return false;
  }

  var str = new String(img.src);
  if(str.indexOf("on") == -1){
    return false;
  } else {
    if(janela.nomeJanela == JANS[JANS.length-1].nomeJanela) {
      JANS[JANS.length-1].guardaCorFundoTitulo = JANS[JANS.length-1].corFundoTitulo;
      JANS[JANS.length-1].setCorFundoTitulo("#F5FFFB");

      var aux = JANS[JANS.length-1];
      for(var i = JANS.length-1;i > 0;i--) {
        JANS[i] = JANS[i - 1];
      }
      JANS[0] = aux;
      JANS[JANS.length-1].setCorFundoTitulo("#316648");
    }

    str = new String(img.src);
    if(str.indexOf("_2_") == -1) {
      JanPosX = (typeof(JanPosX)=="undefined" || JanPosX=="")?1:JanPosX;
      JanPosY = (typeof(JanPosY)=="undefined" || JanPosY=="")?400:JanPosY;
      if(JanPosX >= 600) {
        JanPosX = 1;
        JanPosY = JanPosY - 27;
      }

      if(typeof(janela.px) == "undefined" && typeof(janela.py) == "undefined") {
        janela.px = JanPosX;
        janela.py = JanPosY;
        janela.Wi = janela.moldura.style.width;
        janela.Hi = janela.moldura.style.height;
        janela.Pl = janela.moldura.style.left;
        janela.Pt = janela.moldura.style.top;
        JanPosX += (janela.titulo.length * 5) + 52;
      }
    
      janela.setAltura(1);
      janela.setLargura(1);
      janela.setPosX(janela.px);
      janela.setPosY(janela.py);
      img.src = BASE_URL + '/public/assets/images/jan_mini_2_on.gif';
    } else {
      img.src = BASE_URL + '/public/assets/images/jan_mini_on.gif';
      janela.setAltura(janela.Hi);
      janela.setLargura(janela.Wi);
      janela.setPosX(janela.Pl);
      janela.setPosY(janela.Pt);
      janela.focus();
      SetCookie("modulo",janela.nomeJanela);

      var aux = JANS[janela.nomeJanela];
      var j = 0;
      for(var i = 0;i < JANS.length;i++) {
        if(aux.nomeJanela != JANS[i].nomeJanela){
          JANS[j++] = JANS[i];
        }
      }

      if(JANS[JANS.length-2]){
        JANS[JANS.length-2].guardaCorFundoTitulo = JANS[JANS.length-2].corFundoTitulo;
        JANS[JANS.length-2].setCorFundoTitulo("#F5FFFB");
      }

      if(JANS[JANS.length-1]){
        JANS[JANS.length-1] = aux;
        JANS[JANS.length-1].setCorFundoTitulo("#316648");
      }
    }
  }
}

function js_FecharJan(img,JanElA) {
  var str = new String(img.src);
  if(str.indexOf("on") == -1){
    return false;
  } else {
    var janela = eval(JanElA);
    if(JANS.isModal == 1) {
      if(JANS[JANS.length-1].nomeJanela != janela.nomeJanela){
        return false;
      }
    }
    janela.hide();
    return true;
  }
}

function criaJanela(nomeJan,arquivo,cabecalho,visivel,topo,esquerda,altura,largura) {

  var camada = document.createElement("DIV");
  var tabela1 = document.createElement("TABLE");
  var tabela2 = document.createElement("TABLE");
  var quadro = document.createElement("IFRAME");
  var img1 = document.createElement("IMG");
  var img2 = document.createElement("IMG");
  var img3 = document.createElement("IMG");

  img3.setAttribute("src", BASE_URL + "/public/assets/images/jan_fechar_on.gif");
  img3.setAttribute("title","Fechar");
  img3.setAttribute("border","0");
  img3.style.cursor = "hand";
  img3.onclick = function() { js_FecharJan(this,nomeJan); };

  img2.setAttribute("src", BASE_URL + "/public/assets/images/jan_max_off.gif");
  img2.setAttribute("title","Maximizar");
  img2.setAttribute("border","0");
  img2.style.cursor = "hand";
  img2.onclick = function() { js_MinimizarJan(this,nomeJan); };

  img1.setAttribute("src", BASE_URL + "/public/assets/images/jan_mini_on.gif");
  img1.setAttribute("title","Minimizar");
  img1.setAttribute("border","0");
  img1.style.cursor = "hand";
  img1.onclick = function() { js_MinimizarJan(this,nomeJan); };

  camada.setAttribute("id","Jan" + nomeJan);
  tabela1.setAttribute("cellSpacing",0);
  tabela1.setAttribute("cellPadding",2);
  tabela1.setAttribute("border",0);
  tabela1.setAttribute("width","100%");
  tabela1.setAttribute("height","100%");

  tabela1.style.borderColor = "#f0f0f0 #606060 #404040 #d0d0d0";
  tabela1.style.borderStyle = "solid";
  tabela1.style.borderWidth = "2px";

  tabela2.setAttribute("cellSpacing",0);
  tabela2.setAttribute("cellPadding",0);
  tabela2.setAttribute("border",0);
  tabela2.setAttribute("width","100%");

  quadro.setAttribute("frameBorder","1");
  quadro.setAttribute("height","100%");
  quadro.setAttribute("width","100%");
  quadro.setAttribute("id","IF" + nomeJan);
  quadro.setAttribute("name","IF" + nomeJan);
  quadro.setAttribute("scrolling","auto");

  var tab1Linha1 = tabela1.insertRow(0);
  var tab1Linha2 = tabela1.insertRow(1);
  var tab2Linha1 = tabela2.insertRow(0);

  var tab1Coluna1 = tab1Linha1.insertCell(0);
  var tab1Coluna2 = tab1Linha2.insertCell(0);
  var tab2Coluna1 = tab2Linha1.insertCell(0);
  var tab2Coluna2 = tab2Linha1.insertCell(1);

  tab2Linha1.setAttribute("id","CF" + nomeJan);
  tab2Linha1.style.backgroundColor = '#316648';
  tab1Linha1.style.backgroundColor = '#F5FFFB';
  tab2Coluna1.style.whiteSpace = "nowrap";
  tab2Coluna1.onmousedown = function(event) { js_engage(document.getElementById('Jan' + nomeJan),event); };
  tab2Coluna1.onmouseup = function(event) { js_release(document.getElementById('Jan' + nomeJan),event);};
  tab2Coluna1.onmousemove = function(event) { js_dragIt(document.getElementById('Jan' + nomeJan),event);};
  tab2Coluna1.onmouseout = function(event) { js_release(document.getElementById('Jan' + nomeJan),event);};
  tab2Coluna1.setAttribute("width","80%");
  tab2Coluna1.style.cursor = 'hand';
  tab2Coluna1.style.fontWeight = 'bold';
  tab2Coluna1.style.color = 'white';
  tab2Coluna1.style.fontFamily = 'Arial, Helvetica, sans-serif';
  tab2Coluna1.style.fontSize = '11px';
  tab2Coluna1.innerHTML =  (typeof(cabecalho)=="undefined" || cabecalho=="")?'&nbsp; DBSeller Informática Ltda':('&nbsp;' + cabecalho);
  tab2Coluna1.setAttribute("nowrap","1");
  tab2Coluna2.setAttribute("nowrap","1");
  tab2Coluna2.setAttribute("width","20%");
  tab2Coluna2.setAttribute("align","right");
  tab2Coluna2.setAttribute("valign","middle");

  tab1Coluna2.setAttribute("width","100%");
  tab1Coluna2.setAttribute("height","100%");
  camada.style.backgroundColor = "#F5FFFB";
  camada.style.layerBackgroundColor = "#F5FFFB";
  camada.style.border = "0px outset #666666";
  camada.style.position = "absolute";
  camada.style.left = esquerda;
  camada.style.top = topo;
  camada.style.zIndex = "1";
  camada.style.visibility = 'hidden';
  camada.style.width = altura;
  camada.style.height = largura;
  tab2Coluna2.appendChild(img1);
  tab2Coluna2.appendChild(img2);
  tab2Coluna2.appendChild(img3);
  tab1Coluna1.appendChild(tabela2);
  tab1Coluna2.appendChild(quadro);
  camada.appendChild(tabela1);
  document.body.appendChild(camada);


  eval(nomeJan + " = new janela(document.getElementById('Jan" + nomeJan + "'),document.getElementById('CF" + nomeJan + "'),IF" + nomeJan + ")");
  document.getElementById('IF' + nomeJan).src = arquivo;

  eval(nomeJan + ".focus()");
  return eval(nomeJan);
}

function janela(janP,cFt,Iframe) {
  this.moldura = janP;
  this.jan = Iframe;
  this.janFrame = Iframe.frameElement;
  this.nomeJanela = janP.id.substr(3);
  this.titulo = new String(cFt.firstChild.innerHTML);
  document.cookie = "modulo=" + janP.id;
  netscape = navigator.appName == "Netscape"?1:0;

  if(typeof(JANS)=="undefined") {
    JANS = new Array();
    JANS.isModal = 0;
  } else {
    for(var i = 0;i < JANS.length;i++) {
      JANS[i].guardaCorFundoTitulo = JANS[i].corFundoTitulo;
      JANS[i].setCorFundoTitulo("#F5FFFB");
    }
  }

  JANS[this.nomeJanela] = this;
  JANS.push(this);

  function setTarget() {
    var args = setTarget.arguments;
    var F = (typeof(args[0])=="undefined" || args[0]=="")?"form1":args[0];
    document.forms[F].target = Iframe.name;
  }
  
  this.setTarget = setTarget;

  function setTitulo(t) {
    cFt.firstChild.innerHTML = '&nbsp;' + t;
    this.titulo = new String('&nbsp;' + t);
  }

  this.setTitulo = setTitulo;
  this.titulo = new String(cFt.firstChild.innerHTML);

  function setCorFundoTitulo(cor) {
    cFt.style.backgroundColor = cor;
    this.corFundoTitulo = cor;
  }

  this.setCorFundoTitulo = setCorFundoTitulo;
  this.corFundoTitulo = cFt.style.backgroundColor;

  function setCorTitulo(cor) {
    cFt.firstChild.style.color = cor;
    this.corTitulo = cor;
  }

  this.setCorTitulo = setCorTitulo;
  this.corTitulo = cFt.firstChild.style.color;

  function setFonteTitulo(f) {
    cFt.firstChild.style.fontFamily = f;
    this.fonteTitulo = f;
  }

  this.setFonteTitulo = setFonteTitulo;
  this.fonteTitulo = cFt.firstChild.style.fontFamily;

  function setTamTitulo(t) {
    cFt.firstChild.style.fontSize = t;
    this.tamTitulo = t;
  }

  this.setTamTitulo = setTamTitulo;
  this.tamTitulo = cFt.firstChild.style.fontSize;

  function setPosX(pos) {
    janP.style.left = pos;
    this.posX = pos;
  }

  this.setPosX = setPosX;
  this.posX = janP.style.left;

  function setPosY(pos) {
    if(typeof(pos)!='undefined' && pos<20){
      pos = 20;
    }
    janP.style.top = pos;
    this.posY = pos;
  }

  this.setPosY = setPosY;
  this.posY = janP.style.top;

  function setLargura(l) {
    janP.style.width = l;
    this.largura = l;
  }

  this.setLargura = setLargura;
  this.largura = janP.style.width;

  function setAltura(a) {
    janP.style.height = a;
    this.altura = a;
  }

  this.setAltura = setAltura;
  this.altura = janP.style.height;

  function focus() {
    janP.style.zIndex = Zindex++;
  }
  
  this.focus = focus;

  function show() {
    empilhaJanelas(this.nomeJanela);
    if(JANS.length > 1){
      JANS[JANS.length-2].setCorFundoTitulo("#F5FFFB");
    }
    janP.style.visibility = 'visible';
  }
  
  this.show = show;
  function hide() {
    var aux = JANS[JANS.length-1];
    for(var i = JANS.length-1;i > 0;i--){
      JANS[i] = JANS[i - 1];
    }

    JANS[0] = aux;
    JANS[JANS.length-1].setCorFundoTitulo("#316648");
    janP.style.visibility = 'hidden';
  }
  
  this.hide = hide;
  
  function procuraNo(obj,nome) {
    nome = nome.toUpperCase();
    if(obj.childNodes.length > 0) {
      for(var i = 0;i < obj.childNodes.length;i++) {
        if(obj.childNodes[i].nodeName == nome) {
          try {
            ObjRet = obj.childNodes[i];
          } catch(e) {
          }
          
          return true;
        }
        procuraNo(obj.childNodes[i],nome);
      }
    }
  }

  function limpaTela() {
    procuraNo(Iframe.document,"body");
    corpo = ObjRet;
    var documento = corpo.childNodes;
    do {
      for(var i = 0;i < documento.length;i++) {
        corpo.removeChild(documento[i]);
      }
    } while(documento.length != 0);
  }

  this.limpaTela = limpaTela;

  function mostraMsg() {
    var args = mostraMsg.arguments;
    var msg = (typeof(args[0])=="undefined" || args[0]=="")?"Processando...":args[0];
    var cor = (typeof(args[1])=="undefined" || args[1]=="")?"white":args[1];
    var Larg = (typeof(args[2])=="undefined" || args[2]=="")?this.moldura.style.width:args[2];
    var Alt = (typeof(args[3])=="undefined" || args[3]=="")?this.moldura.style.height:args[3];
    var PosX = (typeof(args[4])=="undefined" || args[4]=="")?"0":args[4];
    var PosY = (typeof(args[5])=="undefined" || args[5]=="")?"0":args[5];

    if(elem = document.getElementById("mensagem") ){
      elem.parentNode.removeChild(elem);
    }
    
    var camada = Iframe.document.createElement("DIV");
    camada.setAttribute("id","mensagem");

    procuraNo(Iframe.document,"body");
    try {
      ObjRet.appendChild(camada);
      var elem = Iframe.document.getElementById("mensagem");
      elem.innerHTML = "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='" + Larg + "' height='" + Alt + "' align='center' valign='middle'><strong>" + msg + "</strong></td></tr></table>";
      elem.style.backgroundColor = cor;
      elem.style.layerBackgroundColor = cor;
      elem.style.position = "absolute";
      elem.style.left = "0px";
      elem.style.top = "0px";
      elem.style.zIndex = "100";
      elem.style.visibility = 'visible';
      elem.style.width = Larg;
      elem.style.height = Alt;
    } catch(e) {}
  }
  
  this.mostraMsg = mostraMsg;
  function setJanBotoes(str) {
    var s = new String(str);
    var img1 = cFt.childNodes[1].childNodes[0];
    var img2 = cFt.childNodes[1].childNodes[1];
    var img3 = cFt.childNodes[1].childNodes[2];

    kp = 0x4;
    m = kp & s;
    kp >>= 1;
    img1.src = m? BASE_URL + "/public/assets/images/jan_mini_on.gif" : BASE_URL + "/public/assets/images/jan_mini_off.gif";
    img1.style.cursor = m?"hand":"";
    m = kp & s;
    kp >>= 1;
    img2.src = m? BASE_URL + "/public/assets/images/jan_max_on.gif" : BASE_URL + "/public/assets/images/jan_max_off.gif";
    img2.style.cursor = m?"hand":"";
    m = kp & s;
    kp >>= 1;
    img3.src = m? BASE_URL + "/public/assets/images/jan_fechar_on.gif" : BASE_URL + "/public/assets/images/jan_fechar_off.gif";
    img3.style.cursor = m?"hand":"";
  }

  this.setJanBotoes = setJanBotoes;

  function setModal() {
    JANS.isModal = 1;
  }

  this.setModal = setModal;

  function setNoModal() {
    JANS.isModal = 0;
  }

  this.setNoModal = setNoModal;

  function liberarJanBTMinimizar(liberar){
    var img1 = cFt.childNodes[1].childNodes[0];
    if(liberar == true){
      img1.src   = BASE_URL + "/public/assets/images/jan_mini_on.png";
      img1.title = "Minimizar";
    }else{
      img1.src   = BASE_URL + "/public/assets/images/jan_mini_off.png";
      img1.title = "Minimizar desabilitado";
    }
  }

  this.liberarJanBTMinimizar = liberarJanBTMinimizar;
  function liberarJanBTMaximizar(liberar){
    var img2 = cFt.childNodes[1].childNodes[1];
    if(liberar == true){
      img2.src   = BASE_URL + "/public/assets/images/jan_max_on.png";
      img2.title = "Maximizar";
    }else{
      img2.src   = BASE_URL + "/public/assets/images/jan_max_off.png";
      img2.title = "Maximizar desabilitado";
    }
  }

}

