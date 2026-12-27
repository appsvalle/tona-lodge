package org.tonalodge.app;
public final class UrlPolicyTest {
 private static int count;
 private static void check(boolean x,String label){if(!x)throw new AssertionError(label);count++;}
 public static void main(String[] args){
  check(UrlPolicy.isOwn("https://tonalodge.org/"),"HTTPS home");
  check(UrlPolicy.isOwn("https://www.tonalodge.org/wp-admin/"),"www admin route");
  check(UrlPolicy.isOwn("https://TONALODGE.ORG:443/enquire/?a=1"),"case and standard TLS port");
  check(!UrlPolicy.isOwn("http://tonalodge.org/"),"reject HTTP");
  check(!UrlPolicy.isOwn("https://tonalodge.org.evil.invalid/"),"reject suffix spoof");
  check(!UrlPolicy.isOwn("https://evil.invalid/?host=tonalodge.org"),"reject query spoof");
  check(!UrlPolicy.isOwn("https://tonalodge.org:8443/"),"reject other port");
  check(!UrlPolicy.isOwn("https://user:pass@tonalodge.org/"),"reject URL credentials");
  check(!UrlPolicy.isOwn("file:///etc/hosts"),"reject local files");
  check(!UrlPolicy.isOwn("javascript:alert(1)"),"reject script URLs");
  check(!UrlPolicy.isOwn("/wp-admin/"),"reject relative origin");
  check(!UrlPolicy.isOwn(null),"reject null");
  check(!UrlPolicy.isOwn("not a URL"),"reject malformed input");
  System.out.println(count+" URL policy checks passed; no live network or credentials used.");
 }
}
