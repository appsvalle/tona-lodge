package org.tonalodge.app;
import java.net.URI;
/** Exact HTTPS-origin policy shared by navigation and authenticated downloads. */
public final class UrlPolicy {
 private UrlPolicy(){}
 public static boolean isOwn(String value){try{if(value==null)return false;URI u=new URI(value);return "https".equalsIgnoreCase(u.getScheme())&&("tonalodge.org".equalsIgnoreCase(u.getHost())||"www.tonalodge.org".equalsIgnoreCase(u.getHost()))&&(u.getPort()==-1||u.getPort()==443)&&u.getRawUserInfo()==null;}catch(Exception e){return false;}}
}
